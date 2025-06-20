<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Announcement Notification</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333333;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
        }
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content-box {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin: 20px;
            padding: 25px;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .announcement-title {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 12px;
            color: #7f8c8d;
            border-top: 1px solid #eeeeee;
        }
    </style>
</head>
<body>
<div class="email-container">
    <div class="header">
        <h2>FSKTM FYP Supervisor Selection System</h2>
    </div>

    <div class="content-box">
        <div class="announcement-title">New Announcement Notification</div>

        <p>Dear User,</p>

        <p>A new announcement has been posted:</p>
z
        <div style="background-color: #f8f9fa; padding: 15px; border-left: 4px solid #3498db; margin: 15px 0;">
            <p><?= $ann_title ?></p>
            <strong><?= esc($ann_title ?? 'New announcement') ?></strong>
        </div>

        <p>Please click the button below to view the full announcement:</p>

        <div style="text-align: center; margin: 25px 0;">
            <a href="<?= esc($link ?? base_url()) ?>" class="button">View Announcement</a>
        </div>

        <p>If the button doesn't work, copy and paste this link into your browser:<br>
            <small><?= esc($link ?? base_url()) ?></small></p>
    </div>

    <div class="footer">
        <p>This is an automated notification. Please do not reply to this email.</p>
        <p>© <?= date('Y') ?> FSKTM FYP Supervisor Selection System. All rights reserved.</p>
    </div>
</div>
</body>
</html>