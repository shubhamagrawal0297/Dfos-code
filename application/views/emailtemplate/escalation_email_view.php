<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333333; margin: 0; padding: 0; }
        .container { width: 100%; max-width: 600px; margin: 20px auto; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden; }
        .header { background-color: #d9534f; color: #ffffff; padding: 20px; text-align: center; }
        .content { padding: 30px; background-color: #ffffff; }
        .ticket-card { background-color: #f9f9f9; border-left: 4px solid #d9534f; padding: 15px; margin: 20px 0; border-radius: 4px; }
        .label { font-weight: bold; color: #555555; width: 140px; display: inline-block; }
        .footer { background-color: #f4f4f4; padding: 20px; text-align: center; font-size: 12px; color: #777777; }
        .status-badge { background-color: #f0ad4e; color: white; padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin: 0;">Escalation Notice</h2>
            <p style="margin: 5px 0 0 0; font-size: 14px; opacity: 0.9;">Action Required: Pending Ticket Resolution</p>
        </div>
        <div class="content">
            <div style='text-align: center;'>
                <img src="<?=site_url('assets/image_used/logo_name.png');?>" alt='Logo' style='max-height: 50px; width: auto;'>
            </div>
            <p>Dear Team,</p>
            <p>Hope you are doing well.</p>
            <p>I would like to bring to your attention that the following ticket(s) are still open and pending resolution:</p>
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f9f9f9; border-left: 4px solid #d9534f;border-radius: 4px;">
                <tr>
                    <td style="padding: 20px;">
                        <h3 style="margin: 0 0 15px 0; color: #d9534f; font-family: Arial, sans-serif; border-bottom: 1px solid #eeeeee; padding-bottom: 10px; font-size: 18px;">
                            Ticket Details:
                        </h3>
                        
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td width="150" style="padding: 5px 0; font-family: Arial, sans-serif; font-weight: bold; color: #555555; vertical-align: top;">Ticket ID:</td>
                                <td style="padding: 5px 0; font-family: Arial, sans-serif; color: #333333;">
                                    <strong><?= $ticket_details->service_ticket_no; ?></strong>
                                </td>
                            </tr>
                            
                            <tr>
                                <td width="150" style="padding: 5px 0; font-family: Arial, sans-serif; font-weight: bold; color: #555555; vertical-align: top;">Issue Description:</td>
                                <td style="padding: 5px 0; font-family: Arial, sans-serif; color: #333333;">
                                    <?= $ticket_details->service_remark; ?>
                                </td>
                            </tr>
                            
                            <tr>
                                <td width="150" style="padding: 5px 0; font-family: Arial, sans-serif; font-weight: bold; color: #555555; vertical-align: top;">Date Raised:</td>
                                <td style="padding: 5px 0; font-family: Arial, sans-serif; color: #333333;">
                                    <?= date('d-M-Y H:i A', strtotime($ticket_details->created_at)); ?>
                                </td>
                            </tr>
                            
                            <tr>
                                <td width="150" style="padding: 5px 0; font-family: Arial, sans-serif; font-weight: bold; color: #555555; vertical-align: top;">Current Status:</td>
                                <td style="padding: 5px 0; font-family: Arial, sans-serif;">
                                    <span style="background-color: #f0ad4e; color: #ffffff; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; text-transform: uppercase;">
                                        Pending
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <p>Despite previous follow-ups, the issue remains unresolved. We kindly request you to prioritize this matter.</p>
            
            <p>Looking forward to your prompt response and resolution.</p>
            
            <!-- <p style="margin-bottom: 0;">Best Regards</p> -->
            <!-- <p style="margin-top: 5px;"><strong>System Administrator</strong></p> -->
            <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;'>
                <p style='margin: 0; font-size: 14px;'>Best Regards,</p>
                <p style='margin: 0; font-weight: bold; color: #1a73e8;'><?= $ticket_details->user_name ?? ''; ?></p>
            </div>
        </div>
    </div>
</body>
</html>
<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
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
                <p style="color: #555555;">Designx Team</p>
            </td>
        </tr>
    </table>
</body>
</html> -->
