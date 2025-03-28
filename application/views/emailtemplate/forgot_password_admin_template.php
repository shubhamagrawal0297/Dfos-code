<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Request</title>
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
        <div class="header">Customer Password Reset Request</div>
        <div class="content">
            <p>Hello Admin,</p>
            <p>A customer has requested a password reset. Below are the details:</p>
            <p><strong>Name:</strong> <?=$customer_name;?></p>
            <p><strong>Email:</strong> <?=$customer_email;?></p>
            <p><strong>Requested On:</strong> <?=$requested_date;?></p>
            <p><strong>Description:</strong> <?=$description;?></p>
            <p>Please take the necessary action if required.</p>
            <p>Best Regards,<br>Support Team <?=APP_TITLE;?></p>
        </div>
        <div class="footer">
            &copy; <?=date('Y');?> NRV designx Pvt Ltd. All Rights Reserved.
        </div>
    </div>
</body>
</html>
