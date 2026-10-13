<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/OpenAIClient.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

try {
    $config = dag_ai_config(false);
    $client = new OpenAIClient($config['api_key'], $config['timeout']);
    $knowledgeRoot = realpath(__DIR__ . '/../knowledge_base');
    if ($knowledgeRoot === false) {
        throw new RuntimeException('knowledge_base directory was not found.');
    }

    $store = $client->json('POST', '/v1/vector_stores', [
        'name' => 'DfOS ManEx v5 DAG generator',
    ]);
    $vectorStoreId = $store['id'] ?? null;
    if (!is_string($vectorStoreId)) {
        throw new RuntimeException('Vector-store creation returned no ID.');
    }

    $extensions = ['md', 'py', 'txt', 'json', 'js'];
    $files = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($knowledgeRoot, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $fileInfo) {
        if (!$fileInfo->isFile()) {
            continue;
        }
        $extension = strtolower($fileInfo->getExtension());
        if (in_array($extension, $extensions, true)) {
            $files[] = $fileInfo->getPathname();
        }
    }
    sort($files, SORT_STRING);

    foreach ($files as $index => $path) {
        $relative = ltrim(substr($path, strlen($knowledgeRoot)), DIRECTORY_SEPARATOR);
        fwrite(STDOUT, sprintf("[%d/%d] Uploading %s\n", $index + 1, count($files), $relative));
        $uploaded = $client->uploadFile($path);
        $fileId = $uploaded['id'] ?? null;
        if (!is_string($fileId)) {
            throw new RuntimeException("Upload returned no file ID for {$relative}");
        }
        $client->json('POST', "/v1/vector_stores/{$vectorStoreId}/files", [
            'file_id' => $fileId,
            'attributes' => [
                'relative_path' => substr($relative, 0, 512),
                'project' => 'dfos-manex-v5',
            ],
        ]);
    }

    $deadline = time() + 900;
    do {
        $status = $client->json('GET', "/v1/vector_stores/{$vectorStoreId}");
        $counts = $status['file_counts'] ?? [];
        $inProgress = (int) ($counts['in_progress'] ?? 0);
        $failed = (int) ($counts['failed'] ?? 0);
        fwrite(STDOUT, "Indexing: " . json_encode($counts, JSON_UNESCAPED_SLASHES) . PHP_EOL);
        if ($failed > 0) {
            throw new RuntimeException("{$failed} knowledge-base file(s) failed indexing.");
        }
        if ($inProgress === 0 && (int) ($counts['completed'] ?? 0) === count($files)) {
            break;
        }
        if (time() >= $deadline) {
            throw new RuntimeException('Timed out while waiting for vector-store indexing.');
        }
        sleep(3);
    } while (true);

    fwrite(STDOUT, "\nUpload complete. Add this to the web-server environment:\n");
    fwrite(STDOUT, "OPENAI_VECTOR_STORE_ID={$vectorStoreId}\n");
} catch (Throwable $e) {
    fwrite(STDERR, 'ERROR: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

