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
    public function dashboard()
    {
        $announcement = new Announcement();
        $data = $announcement->getAnnouncement();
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
        $announcement = new Announcement();
        $data = $announcement->getStudentAnnouncement();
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
            $announcement = new Announcement();
            $data = $announcement->selectAnnouncetion($id);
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

        $announcement = new Announcement();

        if ($action == "update") {
            $announcement->updateAnnouncement($data['ann_id'], $data);
            $response = $this->response->setJSON([
                'success' => true,
                'message' => 'Post updated successfully',
                'data' => $data
            ]);
        } else {
            $announcement->insert($data);

//            if ($data['ann_view'] == 1) {
//                $students = new Student();
//                $emails = $students->getAllStudentEmail();
//                $failedEmails = [];
//
//                foreach ($emails as $email) {
//                    if (!sendEmails($email, $data['ann_title'], $data['ann_detail'])) {
//                        log_message('error', 'Failed to send email to: ' . $email);
//                        $failedEmails[] = $email;
//                    }
//                }
//
//                if (!empty($failedEmails)) {
//                    // Handle failed emails - maybe add to a retry queue or notify admin
//                    log_message('error', 'Failed to send emails to: ' . implode(', ', $failedEmails));
//                }
//            } elseif ($data['ann_view'] == 2) {
//                $svs = new Supervisor();
//                $emails = $svs->getAllSVEmails();
//                foreach ($emails as $email) {
//                    sendEmails($email, $data['ann_title'], $data['ann_detail']);
//                }
//            }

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
        $announcement = new Announcement();
        $res = $announcement->deleteAnnouncement($id);
        if ($res) {
            return redirect()->back()->with('success', 'Post deleted successfully');
        }
    }
}
