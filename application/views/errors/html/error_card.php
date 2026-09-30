<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('error_page_safe_back_url')) {
    function error_page_safe_back_url()
    {
        $base = config_item('base_url');
        $fallback = (is_string($base) && $base !== '') ? $base : '/';

        if (empty($_SERVER['HTTP_REFERER']) || !is_string($_SERVER['HTTP_REFERER'])) {
            return $fallback;
        }

        $parts = parse_url($_SERVER['HTTP_REFERER']);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return $fallback;
        }

        $scheme = strtolower($parts['scheme']);
        if ($scheme !== 'http' && $scheme !== 'https') {
            return $fallback;
        }

        $requestHost = isset($_SERVER['HTTP_HOST']) ? strtolower((string) $_SERVER['HTTP_HOST']) : '';
        $requestHost = preg_replace('/:\d+$/', '', $requestHost);
        if ($requestHost === '' || strtolower($parts['host']) !== $requestHost) {
            return $fallback;
        }

        return $_SERVER['HTTP_REFERER'];
    }
}

$errorCode = isset($errorCode) ? (string) $errorCode : 'Error';
$errorTitle = isset($errorTitle) ? (string) $errorTitle : 'Something went wrong';
$errorText = isset($errorText) ? (string) $errorText : 'Please go back and try again.';
$backUrl = error_page_safe_back_url();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($errorTitle, ENT_QUOTES, 'UTF-8'); ?></title>
<style>
    :root {
        --bg: #f5f7fb;
        --card-bg: #ffffff;
        --primary: #3f51b5;
        --text: #1f2937;
        --subtext: #6b7280;
    }
    * { box-sizing: border-box; }
    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        background: var(--bg);
        color: var(--text);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }
    .error-card {
        width: 100%;
        max-width: 560px;
        background: var(--card-bg);
        border-radius: 16px;
        box-shadow: 0 12px 32px rgba(17, 24, 39, 0.12);
        padding: 36px 28px 32px;
        text-align: center;
    }
    .error-icon {
        width: 72px;
        height: 72px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #eef0fb;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .error-icon svg {
        width: 34px;
        height: 34px;
        fill: none;
        stroke: var(--primary);
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .status-code {
        color: var(--primary);
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 1.2px;
        margin-bottom: 8px;
    }
    h1 {
        margin: 0 0 10px;
        font-size: 28px;
        line-height: 1.25;
        font-weight: 700;
    }
    p {
        margin: 0 auto 24px;
        max-width: 440px;
        color: var(--subtext);
        font-size: 15px;
        line-height: 1.6;
    }
    .btn {
        display: inline-block;
        background: var(--primary);
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        padding: 11px 18px;
        font-weight: 600;
        font-size: 14px;
    }
    .btn:hover { opacity: 0.95; }
</style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="M12 8v5"></path>
                <path d="M12 16.5h.01"></path>
            </svg>
        </div>
        <div class="status-code">ERROR <?php echo htmlspecialchars($errorCode, ENT_QUOTES, 'UTF-8'); ?></div>
        <h1><?php echo htmlspecialchars($errorTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p><?php echo htmlspecialchars($errorText, ENT_QUOTES, 'UTF-8'); ?></p>
        <a class="btn" href="<?php echo htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8'); ?>">Go Back</a>
    </div>
</body>
</html>
