<?php

namespace App\Jobs;

use CodeIgniter\Config\Services;
use CodeIgniter\Queue\BaseJob;
use CodeIgniter\Queue\Interfaces\JobInterface;

class Notification extends BaseJob implements JobInterface
{
    public function process()
    {
        $data = (array) $this->data;

        $view = $data['view'] ?? 'email/default_notification';
        $logContext = ['job_id' => $this->jobID]; // Add job ID for tracing

        try {
            // Handle different email types
            if ($view === 'email/remove_noti') {
                $emailData = [
                    'sv_info' => $data['message'],
                    'link' => $data['link'] ?? base_url()
                ];
                log_message('info', "Processing removal notification", $logContext);
            } else {
                $emailData = [
                    'ann_title' => $data['message'] ?? 'New Notification',
                    'link' => $data['link'] ?? base_url()
                ];
                log_message('info', "Processing standard notification", $logContext);
            }

            $email = Services::email();
            $email->setTo($data['to']);
            $email->setSubject("New Notification from FSKTM FYP Supervision System");
            $email->setMessage(view($view, $emailData));

            if ($email->send()) {
                log_message('info', "Email successfully sent to {$data['to']}", $logContext);
            } else {
                $debug = $email->printDebugger(['headers']);
                log_message('error', "Email failed to {$data['to']}. Debug: {$debug}", $logContext);
                throw new \RuntimeException("Email delivery failed");
            }

        } catch (\Exception $e) {
            log_message('error', "Job failed: " . $e->getMessage(), $logContext);
            throw $e; // Re-throw for queue to handle retries
        }
    }
}