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

        try {
            // Handle different email types
            if ($view === 'email/remove_noti') {
                $emailData = [
                    'sv_name' => $data['name'],
                    'sv_info' => $data['message'],
                    'link' => $data['link'] ?? base_url()
                ];
            } else {
                $emailData = [
                    'ann_title' => $data['message'] ?? 'New Notification',
                    'link' => $data['link'] ?? base_url()
                ];
            }

            $email = Services::email();
            $email->setTo($data['to']);
            $email->setSubject("New Notification from FSKTM FYP Supervision System");
            $email->setMessage(view($view, $emailData));

            if ($email->send()) {
                log_message('info', "Email successfully sent to {$data['to']}");
            } else {
                $debug = $email->printDebugger(['headers']);
                log_message('error', "Email failed to {$data['to']}. Debug: {$debug}");
                throw new \RuntimeException("Email delivery failed");
            }

        } catch (\Exception $e) {
            log_message('error', "Job failed: " . $e->getMessage());
            throw $e; // Re-throw for queue to handle retries
        }
    }
}