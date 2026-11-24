<?php
$dashboardUrl = isset($reporturl) ? (string) $reporturl : '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title><?= APP_TITLE; ?> | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }
        iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }
    </style>
</head>
<body>
    <iframe
        src="<?= htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8'); ?>"
        title="Dashboard"
    ></iframe>
</body>
</html>
