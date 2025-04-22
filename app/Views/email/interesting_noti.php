<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Interest Notification</title>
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
        .interest-title {
            font-size: 18px;
            font-weight: bold;
            color: #27ae60;
            margin-bottom: 15px;
        }
        .supervisor-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #27ae60;
            margin: 15px 0;
            border-radius: 4px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #27ae60;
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
        <div class="interest-title">Supervisor Interested in Your Project</div>

        <p>Dear <?= esc($student_name ?? 'Student') ?>,</p>

        <p>We're pleased to inform you that a supervisor has expressed interest in your project:</p>

        <div class="supervisor-info">
            <strong>Supervisor:</strong> <?= esc($supervisor_name ?? 'Supervisor Name') ?><br>
            <strong>Department:</strong> <?= esc($supervisor_dept ?? 'Department') ?><br>
            <strong>Expertise:</strong> <?= esc($supervisor_expertise ?? 'Project Field') ?>
        </div>

        <p><?= esc($supervisor_message ?? 'The supervisor is interested in discussing your project further.') ?></p>

        <div style="text-align: center; margin: 25px 0;">
            <a href="<?= esc($link ?? base_url()) ?>" class="button">View Supervisor Profile</a>
        </div>

        <p>Next steps:</p>
        <ol>
            <li>Review the supervisor's profile</li>
            <li>Respond to this interest notification</li>
            <li>Schedule a meeting if interested</li>
        </ol>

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