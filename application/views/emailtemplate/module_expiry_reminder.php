<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Module Expiry Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333333;
            font-size: 24px;
            margin-bottom: 20px;
        }

        p {
            color: #555555;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .footer {
            background-color: #f4f4f4;
            padding: 10px;
            text-align: center;
            color: #777777;
            border-radius: 0 0 8px 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Dear Admin,</h2>
        <p>Module <strong><?= $module_name ?></strong> will expire in <strong>
            <?= $daysLeft ?></strong> <?= $daysLeft == 1 ? 'day' : 'days' ?>.
        </p>
        <p>Thank you,</p>
        <p>The NRV DesignX PVT LTD Team</p>
    </div>
    <div class="footer">
        &copy; 2024 NRV DesignX PVT LTD. All rights reserved.
    </div>
</body>

</html>