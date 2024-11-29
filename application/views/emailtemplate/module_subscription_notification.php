<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!-- <meta http-equiv="X-UA-Compatible" content="IE=edge"> -->
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Module Subscription Notification</title>
</head>

<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" height="300" style="border-collapse: collapse; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); background-color: #ffffff; margin: 20px auto;">
        <tr>
            <td style="padding: 20px;">
                <p style="color: #555555;">Dear Admin</p>
                <p style="color: #555555;"><?= $company_name ?> has requested to re-new subscription for <?= $module_name ?></p>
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