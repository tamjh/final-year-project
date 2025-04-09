<?php
// Place this in app/Helpers/notification_helper.php

if (!function_exists('sendEmails')) {
    function sendEmails($recipientEmail, $subject, $message)
    {
        // Get email service instance
        $email = \Config\Services::email();
        $port = (int) (getenv('smtp.port') ?: 587);
        // notification configuration
        $config = [
            'protocol' => 'smtp',
            'SMTPHost' => getenv('smtp.host'),
            'SMTPUser' => getenv('smtp.user'),
            'SMTPPass' => "nmfmktqcmlgnnkzw",
            'SMTPPort' => 587,
            'SMTPTimeout' => 30,
            'SMTPCrypto' => 'tls',
            'mailType' => 'html',
            'charset' => 'utf-8',
            'wordWrap' => true,

        ];

        try {
            // Initialize with config
            $email->initialize($config);

            // Set email parameters
            $email->setFrom(getenv('smtp.user'), 'FSKTM Announcements');
            $email->setTo($recipientEmail);
            $email->setSubject($subject);

            if (!is_file(APPPATH . 'Views/email/dashboard_noti.php')) {
                log_message('error', 'notification template file not found at: ' . APPPATH . 'Views/content/coordinator/dashboard_noti.php');
                return false;
            }

            // Load the email template view with correct path
            $emailContent = view('email/dashboard_noti', ['data' => $message], ['debug' => false]);

            // Simple HTML fallback if template fails
            if (empty($emailContent)) {
                $emailContent = '<h1>' . esc($subject) . '</h1><p>' . esc($message) . '</p>';
            }

            $email->setMessage($emailContent);


            // Send email
            if (!$email->send(false)) {
                // Log SMTP config and debugger on failure
                log_message('error', 'Failed to send email.');
                log_message('error', 'SMTP Configuration: ' . json_encode($config));
                log_message('error', 'notification Debugger: ' . $email->printDebugger(['headers']));
                return false;
            }

            return true;

        } catch (\Exception $e) {
            log_message('error', 'notification error: ' . $e->getMessage());
            return false;
        }
    }
}