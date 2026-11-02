<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login OTP</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f7f6; font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="background-color: #f4f7f6; padding: 30px;">
        <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e0e0e0; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">

            <div style="background-color: #1a73e8; padding: 20px; text-align: center;">
                <h2 style="color: #ffffff; margin: 0; font-size: 20px;">Login OTP</h2>
            </div>

            <div style="padding: 30px;">
                <div style="text-align: center; margin-bottom: 20px;">
                    <img src="<?= site_url('assets/image_used/logo_name.png'); ?>" alt="Logo" style="max-height: 50px; width: auto;">
                </div>

                <p style="font-size: 16px;">Dear <strong>User</strong>,</p>
                <p>Your one-time password for logging into Df-OS is below. Please use this OTP to complete your login.</p>

                <hr style="border: 0; border-top: 1px solid #eee; margin: 25px 0;">

                <table style="width: 100%; border-collapse: collapse; border: 1px solid #DEDEDE;">
                    <tr style="border: 1px solid #DEDEDE;">
                        <td style="padding: 16px; color: #000; background-color: #F0F0F0; width: 140px;">One-Time Password:</td>
                        <td style="padding: 16px; font-weight: bold; color: #1a73e8; font-size: 22px; letter-spacing: 4px;"><?= $otp ?></td>
                    </tr>
                </table>

                <div style="margin-top: 25px; background-color: #F0F0F0; border-left: 4px solid #1a73e8; padding: 15px; border-radius: 4px;">
                    <p style="margin: 0; font-size: 14px; color: #333;">
                        This OTP is valid for 10 minutes only. Do not share it with anyone.
                    </p>
                </div>

                <p style="margin-top: 20px; font-size: 15px;">If you did not attempt to log in, please ignore this email or contact support.</p>

                <hr style="border: 0; border-top: 1px solid #eee; margin: 25px 0;">

                <div style="margin-top: 10px; padding-top: 10px;">
                    <p style="margin: 0; font-size: 14px;">Thank you,</p>
                    <p style="margin: 0; font-weight: bold; color: #1a73e8;">DFOS Team</p>
                </div>
            </div>

            <div style="background-color: #f4f4f4; padding: 15px; text-align: center; color: #777777; font-size: 12px;">
                &copy; <?= date('Y'); ?> NRV DesignX PVT LTD. All rights reserved.
            </div>
        </div>
    </div>
</body>

</html>
