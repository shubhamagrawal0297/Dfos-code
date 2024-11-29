<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!-- <meta http-equiv="X-UA-Compatible" content="IE=edge"> -->
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Escalation</title>
</head>

<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" height="300" style="border-collapse: collapse; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); background-color: #ffffff; margin: 20px auto;">
        <tr>
            <td style="padding: 20px;">
                <p style="color: #555555;">Dear User</p>
                <p style="color: #555555;">The ticket no <?= $service_ticket_no ?> has been pending for <?= $hours_passed ?> hours. Kindly take the necessary action to resolve this as soon as possible.</p>
                <p style="color: #555555;">Thanks and Regards,</p>
                <p style="color: #555555;">The NRV Designx PVT LTD Team</p>
            </td>
        </tr>
        <!-- <tr>
            <td style="background-color: #f4f4f4; padding: 10px; text-align: center; color: #777777;">
                &copy; 2024 NRV DesignX PVT LTD. All rights reserved.
            </td>
        </tr> -->
    </table>

</body>

</html>