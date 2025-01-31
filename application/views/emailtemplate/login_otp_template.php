<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!-- <meta http-equiv="X-UA-Compatible" content="IE=edge"> -->
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login OTP</title>
</head>

<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" height="500" style="border-collapse: collapse; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); background-color: #ffffff; margin: 20px auto;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <img src="<?php echo site_url() . MAIN_UPLOAD_PATH ?>assets/image_used/logo_name.png" alt="Logo" width="150">
            </td>
        </tr>
        <tr>
            <td style="padding: 20px;">
                <h2 style="color: #333333; margin-bottom: 20px;">Login OTP</h2>
                <!-- <p style="color: #555555;"><b>Dear <?= $firstname . ' ' . $lastname ?>,</p></b> -->
                <p style="color: #555555;"><b>Dear User,</p></b>
                <p style="color: #555555;">Your one time passwaord: <?= $otp ?></p>
                <p style="color: #555555;">Thank you,</p>
                <p style="color: #555555;">The NRV DesignX PVT LTD Team</p>
            </td>
        </tr>
        <tr>
            <td style="background-color: #f4f4f4; padding: 10px; text-align: center; color: #777777;">
                &copy; 2024 NRV DesignX PVT LTD. All rights reserved.
            </td>
        </tr>
    </table>

</body>

</html>