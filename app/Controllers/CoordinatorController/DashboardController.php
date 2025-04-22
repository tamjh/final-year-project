<?php

namespace App\Controllers\CoordinatorController;

use App\Controllers\BaseController;
use App\Models\Announcement;
use App\Models\Student;
use App\Models\Supervisor;
use App\Validation\AnnouncementValidation;
use Config\Services;

helper("notification");

class DashboardController extends BaseController
{
    private $announcement;

    public function __construct()
    {
        $this->announcement = new Announcement();
    }

    public function dashboard()
    {
        $data = $this->announcement->getAnnouncement();
        require_once APPPATH . 'Libraries/Parsedown.php';
        $parsedown = new \Parsedown();
        $parsedown->setSafeMode(true);
        foreach ($data as &$post) {
            $post['ann_detail'] = $parsedown->text($post['ann_detail']);
        }
        $length = count($data);
        return view('content/coordinator/index', ['post' => $data, 'length' => $length]);
    }

    public function studentDashboard()
    {
        $data = $this->announcement->getStudentAnnouncement();
        require_once APPPATH . 'Libraries/Parsedown.php';
        $parsedown = new \Parsedown();
        foreach ($data as &$post) {
            $post['ann_detail'] = $parsedown->text($post['ann_detail']);
        }
        $length = count($data);
        return view('content/coordinator/index', ['post' => $data, 'length' => $length]);
    }

    public function newPost($id = null)
    {
        $action = "insert";
        $data = [];
        if ($id != null) {
            $action = "update";
            $data = $this->announcement->selectAnnouncetion($id);
        }
        $announcementContent = $data['ann_detail'] ?? "";
        return view('content/coordinator/new_post', ['annContent' => $announcementContent, 'data' => $data, 'action' => $action]);
    }

    public function submitPost()
    {
        $validation = \Config\Services::validation();
        $request = new AnnouncementValidation();
        $data = [
            'ann_id' => $this->request->getPost('post_id'),
            'ann_title' => $this->request->getPost('post-title'),
            'ann_view' => $this->request->getPost('post-audience'),
            'ann_detail' => $this->request->getPost('content'),
        ];
        $action = $this->request->getPost('action') ?? "insert";

        // Set the validation rules and messages
        Services::validation()->setRules($request->getRules(), $request->getMessages());

        // Run the validation
        if (!Services::validation()->run($data)) {
            $response = $this->response->setJSON([
                'success' => false,
                'message' => Services::validation()->getErrors(),
            ]);
            // Add new CSRF token to response header
            $response->setHeader('X-CSRF-TOKEN', csrf_hash());
            return $response;
        }

        if ($action == "update") {
            $this->announcement->updateAnnouncement($data['ann_id'], $data);
            $response = $this->response->setJSON([
                'success' => true,
                'message' => 'Post updated successfully',
                'data' => $data
            ]);
        } else {
            $this->announcement->insert($data);

            if(getAnnouncementNoti()['email']){
                $this->sendNotification($data['ann_view'], $data);
            }

            $response = $this->response->setJSON([
                'success' => true,
                'message' => 'Post created successfully',
                'data' => $data
            ]);
        }

        // Add new CSRF token to response header
        $response->setHeader('X-CSRF-TOKEN', csrf_hash());
        return $response;
    }

    public function editPost()
    {
        print_r("Edit Post");
    }

    public function deletePost()
    {
        $id = $this->request->getPost('ann_id');
        $res = $this->announcement->deleteAnnouncement($id);
        if ($res) {
            return redirect()->back()->with('success', 'Post deleted successfully');
        }
    }

    private function sendNotification($ann_view, $data)
    {
        $batch_id = getCurrentBatch()['batch_id'];
        if ($ann_view == 1) {
            $students = new Student();
            $allContacts = $students->getAllStudentContact($batch_id);
            $emails = [];
            foreach ($allContacts as $contact) {
                if (isset($contact['stu_email'][0])) {
                    $emails[] = $contact['stu_email'][0];
                }
            }
            foreach ($emails as $email) {
                $item = [
                    'to' => $email,
                    'message' => $data['ann_title'],
                    'link' => base_url(),
                    'view' => "email/dashboard_noti"
                ];
                Service('queue')->push("notifications", "notification", $item);
            }

        } elseif ($data['ann_view'] == 2) {
            $svs = new Supervisor();
            $allContacts = $svs->getAllSVContact();
            $emails = [];
            foreach ($allContacts as $contact) {
                if (isset($contact['sv_email'][0])) {
                    $emails[] = $contact['sv_email'][0];
                }
            }
            foreach ($emails as $email) {
                $item = [
                    'to' => $email,
                    'message' => $data['ann_title'],
                    'link' => base_url(),
                    'view' => "email/dashboard_noti"
                ];
                Service('queue')->push("notifications", "notification", $item);
            }
        }elseif ($ann_view == 3) {
            $students = new Student();
            $svs = new Supervisor();

            // Get student contacts
            $allStuContacts = $students->getAllStudentContact($batch_id);
            $studentEmails = [];
            foreach ($allStuContacts as $contact) {
                if (isset($contact['stu_email'][0])) {
                    $studentEmails[] = $contact['stu_email'][0];
                }
            }

            // Get supervisor contacts
            $allSVContacts = $svs->getAllSVContact();
            $supervisorEmails = [];
            foreach ($allSVContacts as $contact) {
                if (isset($contact['sv_email'][0])) {
                    $supervisorEmails[] = $contact['sv_email'][0];
                }
            }

            // Combine student and supervisor emails
            $emails = array_merge($studentEmails, $supervisorEmails);

            // Send notifications to both students and supervisors
            foreach ($emails as $email) {
                $item = [
                    'to' => $email,
                    'message' => $data['ann_title'],
                    'link' => base_url(),
                    'view' => "email/dashboard_noti"
                ];
                Service('queue')->push("notifications", "notification", $item);
            }
        }
    }
}
