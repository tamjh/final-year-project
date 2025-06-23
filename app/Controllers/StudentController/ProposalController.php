<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;
use App\Models\Application;
use App\Models\Proposal;
use App\Models\Quota;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;
use App\Validation\ProposalVerification;

class ProposalController extends BaseController
{
    private $proposal, $student, $supervisor, $userModel, $quota, $application;

    public function __construct()
    {
        $this->proposal = new Proposal();
        $this->student = new Student();
        $this->supervisor = new Supervisor();
        $this->userModel = new UsersModel();
        $this->quota = new Quota();
        $this->application = new Application();
    }

    public function index()
    {
        $stu_info = $this->student->getStudentByUserId(user_id());
        $stu_id = $stu_info['stu_id'];
        $isRequest = $this->application->checkApplicationNow($stu_id);

        if ($isRequest) {
            $isRequest['sv_name'] = $this->supervisor->SVProfileById($isRequest['sv_id'])['sv_name'];
        }


        $dep_id = $stu_info['dep_id'];
        $supervisors = $this->supervisor->getSVByCourse($dep_id);
        foreach ($supervisors as &$sv) {
            $sv['user'] = $this->userModel->getUser($sv['user_id'])['user_id'];
            $sv['quota'] = $this->quota->getQuota($sv['sv_id'], getCurrentBatch()['batch_id']);
        }
        $proposal = $this->proposal->getProposal($stu_id);
        if ($proposal === null) {
            $data = [
                'pro_title' => '',
                'pro_description' => '',
                'pro_filePath' => '',
                'supervisor' => $supervisors,
                'isRequest' => $isRequest

            ];
        } else {
            $data = [
                'pro_title' => $proposal['pro_title'],
                'pro_description' => $proposal['pro_description'],
                'pro_filePath' => $proposal['pro_filePath'],
                'supervisor' => $supervisors,
                'isRequest' => $isRequest
            ];
        }

        return view('content/student/proposal', ['proposal' => $data]);
    }

    public function submitProposal()
    {
        $validation = \Config\Services::validation();
        $request = new ProposalVerification();

        $stu_id = $this->student->getStudentByUserId(user_id())['stu_id'];
        $file = $this->request->getFile('pro_filePath');
        $sv_id = $this->request->getPost('sv_id');
        $data = [
            'pro_title' => $this->request->getPost('pro_title'),
            'pro_description' => $this->request->getPost('pro_description'),
        ];

        Services::validation()->setRules($request->getRules(), $request->getMessages());

        if (!Services::validation()->run($data)) {
            return redirect()->back()->with('errors', Services::validation()->getErrors())->withInput();
        }

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($file->getExtension() != 'pdf') {
                return redirect()->back()->with('errors', 'Please upload a PDF file');
            }
            //file name
            $fileName = "user_" . $stu_id . "_proposal.pdf";
            $data['pro_filePath'] = $fileName;
            // check previous proposal
            $existingProposal = $this->proposal->checkFile($stu_id);
            if ($existingProposal && !empty($existingProposal['pro_filePath'])) {
                //delete previous proposal
                $oldPath = FCPATH . 'assets/pdf/' . $existingProposal['pro_filePath'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
        }



        if ($this->proposal->submitProposal($stu_id, $data)) {
            if (isset($fileName)) {
                $file->move(FCPATH . 'assets/pdf/', $fileName);
            }

            if($sv_id > 0){
                $stu = $this->student->getStudentByUserId(user_id());
                $batch_id = getCurrentBatch()['batch_id'];
                $res = $this->application->addApplication($sv_id, $stu['stu_id'], $batch_id);
                $sv_contact_method = $this->supervisor->getCertainSVContact($sv_id);
                if($res){
                    if(getRequestNoti()['email']){
                        $this->sendNotification($sv_contact_method['email']);
                    }
                }
            }

            return redirect()->back()->with('success', 'Proposal submitted successfully');
        } else {
            return redirect()->back()->with('error', 'Proposal submission failed, please try again');
        }
    }

    public function deleteProposal()
    {
        $user_id = user_id();
        $stu_id = $this->student->getStudentByUserId(user_id())['stu_id'];
        $res = $this->proposal->deleteProposal($stu_id);
        if ($res) {
            $fileName = "user_" . $stu_id . "_proposal.pdf";
            $oldPath = FCPATH . 'assets/pdf/' . $fileName;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
            return redirect()->to('student/proposal')->with('success', 'Proposal deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Proposal deletion failed, please try again');
        }
    }
    private function sendNotification($email){
        $item = [
            'to' => $email,
            'link' => base_url(),
            'view' => "email/request_noti"
        ];
        Service('queue')->push("notifications", "notification", $item);
    }

}
