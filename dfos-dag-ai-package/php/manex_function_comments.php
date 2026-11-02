<?php
declare(strict_types=1);

function manexFunctionCommentCatalog(): array
{
    static $catalog = null;
    if (is_array($catalog)) {
        return $catalog;
    }

    $path = __DIR__ . '/manex_function_comments.json';
    if (!is_readable($path)) {
        $catalog = [];
        return $catalog;
    }

    $decoded = json_decode((string) file_get_contents($path), true);
    $catalog = is_array($decoded) ? $decoded : [];
    return $catalog;
}

function manexFunctionNameFromLine(string $stripped): string
{
    if (preg_match('/^(?:\w+\s*=\s*)?ManEx(?:_query_executor)?\.(\w+)\s*\(/', $stripped, $match) !== 1) {
        return '';
    }
    return (string) $match[1];
}

function manexPreviousLinesAreFunctionComments(array $out): bool
{
    if ($out === []) {
        return false;
    }
    $last = ltrim((string) end($out));
    return strpos($last, '# Possible values:') === 0 || strpos($last, '# ') === 0;
}

function manexFvfCombinedHasPivots(string $code): bool
{
    return preg_match('/MAX\s*\(\s*CASE\s+WHEN\s+`?question_id`?/i', $code) === 1;
}

function manexEnsureFvfCombinedPivots(string $code): string
{
    if (preg_match('/FROM\s+`?fvf_combined`?/i', $code) !== 1) {
        return $code;
    }
    if (manexFvfCombinedHasPivots($code)) {
        return $code;
    }

    $pivots = '    MAX(CASE WHEN question_id = REPLACE_WITH_SOURCE_QUESTION_ID THEN answer END) AS REPLACE_WITH_YOUR_VARIABLE,'
        . "\n    MAX(CASE WHEN question_id = REPLACE_WITH_SOURCE_QUESTION_ID THEN answer END) AS REPLACE_WITH_YOUR_VARIABLE,"
        . "\n    MAX(CASE WHEN question_id = REPLACE_WITH_SOURCE_QUESTION_ID THEN answer END) AS REPLACE_WITH_YOUR_VARIABLE";

    $updated = preg_replace(
        '/\n(\s*)(FROM\s+`?fvf_combined`?)/i',
        ",\n" . $pivots . "\n$1$2",
        $code,
        1
    );

    return is_string($updated) ? $updated : $code;
}

function manexAnnotateGeneratedCode(string $code, string $blockTitle = ''): string
{
    $code = str_replace(["\r\n", "\r"], "\n", $code);
    if (trim($code) === '') {
        return $code;
    }

    $catalog = manexFunctionCommentCatalog();
    $callCount = preg_match_all('/ManEx(?:_query_executor)?\.\w+\s*\(/', $code);
    $lines = explode("\n", $code);
    $out = [];
    foreach ($lines as $line) {
        $stripped = ltrim($line);
        $fn = manexFunctionNameFromLine($stripped);
        if ($fn === '' || manexPreviousLinesAreFunctionComments($out)) {
            $out[] = $line;
            continue;
        }

        $meta = $catalog[$fn] ?? [];
        $purpose = (string) ($meta['purpose'] ?? '');
        if ($blockTitle !== '' && $callCount <= 1) {
            $purpose = $blockTitle;
        } elseif ($purpose === '') {
            $purpose = $blockTitle !== '' ? $blockTitle : (string) ($meta['title'] ?? $fn);
        }
        $values = (string) ($meta['values'] ?? '');
        $indent = substr($line, 0, strlen($line) - strlen($stripped));
        $out[] = $indent . '# ' . $purpose;
        if ($values !== '') {
            $out[] = $indent . '# Possible values: ' . $values;
        }
        $out[] = $line;
    }

    return implode("\n", $out);
}
