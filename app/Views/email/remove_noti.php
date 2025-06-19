<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Removal Notification</title>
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
            background-color: #c0392b;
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
        .removal-title {
            font-size: 18px;
            font-weight: bold;
            color: #c0392b;
            margin-bottom: 15px;
        }
        .supervisor-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #c0392b;
            margin: 15px 0;
            border-radius: 4px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #2980b9;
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
        <div class="removal-title">Supervisor Removed You From Supervision</div>

        <p>Dear Student,</p>

        <?php
        $sv_name = $ann_title['sv_name'] ?? 'Supervisor Name';
        $reason = $ann_title['reason'] ?? 'No reason provided';
        ?>
        <p>We regret to inform you that <strong><?= esc($sv_name) ?></strong> has removed you from their supervision list for the Final Year Project (FYP).</p>

        <div class="supervisor-info">
            <strong>Supervisor:</strong> <?= esc($sv_name) ?><br>
            <strong>Reason:</strong> <?= esc($reason) ?>
        </div>


        <p>Please take the following actions:</p>
        <ol>
            <li>Log in to the system to check your project status</li>
            <li>Search for other available supervisors and submit a new supervision request</li>
        </ol>

        <div style="text-align: center; margin: 25px 0;">
            <a href="<?= esc($link ?? base_url()) ?>" class="button">Go to FYP System</a>
        </div>

        <p>If the button doesn't work, copy and paste this link into your browser:<br>
            <small><?= esc($link ?? base_url()) ?></small></p>

        <p>If you have any questions, please contact your department coordinator.</p>
    </div>

    <div class="footer">
        <p>This is an automated notification. Please do not reply to this email.</p>
        <p>© <?= date('Y') ?> FSKTM FYP Supervisor Selection System. All rights reserved.</p>
    </div>
</div>
</body>
</html>
