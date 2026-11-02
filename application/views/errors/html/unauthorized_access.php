<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Unauthorized Access</title>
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
        .unauthorized-card {
            width: 100%;
            max-width: 740px;
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(17, 24, 39, 0.12);
            padding: 28px;
            text-align: center;
        }
        .illustration {
            width: 100%;
            max-width: 340px;
            height: auto;
            margin: 8px auto 22px;
            display: block;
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
        }
        p {
            margin: 0 auto 24px;
            max-width: 540px;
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
        .btn:hover {
            opacity: 0.95;
        }
    </style>
</head>
<body>
    <div class="unauthorized-card">
        <img class="illustration" src="<?= $illustration ?>" alt="Unauthorized Access">
        <div class="status-code">ERROR 403</div>
        <h1>Unauthorized Access</h1>
        <p><?= !empty($message) ? htmlspecialchars($message, ENT_QUOTES, 'UTF-8') : 'You do not have permission to access this page.'; ?></p>
        <a class="btn" href="<?= $back_url ?>">Go Back</a>
    </div>
</body>
</html>
