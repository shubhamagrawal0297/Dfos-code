<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Request Accepted</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
        .content {
            margin-top: 20px;
            font-size: 16px;
            color: #555;
        }
        .footer {
            margin-top: 20px;
            font-size: 14px;
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">Password Reset Request Accepted</div>
        <div class="content">
            <p>Hello <?=$customer_name;?>,</p>
            <p>Your request for a password reset has been accepted. Our admin team will communicate with you shortly to assist with resetting your password.</p>
            <p>If you have any questions, feel free to reach out to our support team.</p>
            <p>Best Regards,<br>Support Team <?=APP_TITLE;?></p>
        </div>
        <div class="footer">
            &copy; <?=date('Y');?> NRV Designx Pvt Ltd. All Rights Reserved.
        </div>
    </div>
</body>
</html>
