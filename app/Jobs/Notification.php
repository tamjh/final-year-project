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

        $emailData = [
            'ann_title' => $data['message'] ?? 'New Notification',
            'link' => $data['link'] ?? base_url()
        ];

        $email = Services::email();
        $email->setTo($data['to']);
        $email->setSubject("New Notification from FSKTM FYP Supervisor Selection System");
        $email->setMessage(view($view, $emailData));

        try {
            if ($email->send()) {
                log_message('info', "Email sent to {$data['to']}");
            } else {
                log_message('error', 'Email failed: ' . $email->printDebugger());
            }
        } catch (\Exception $e) {
            log_message('error', 'Email exception: ' . $e->getMessage());
            throw $e;
        }
    }
}
