<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;
use App\Models\Application;
use App\Models\Quota;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;

class ApplicationController extends BaseController
{
    private $userModel, $student, $supervisor, $quota, $application;

    public function __construct(){
        $this->userModel = new UsersModel();
        $this->student = new Student();
        $this->supervisor = new Supervisor();
        $this->quota = new Quota();
        $this->application = new Application();
    }

    public function index()
    {
        $studentProfile = $this->student->getStudentByUserId(user_id());
        $isRequest = $this->application->checkApplicationNow($studentProfile['stu_id']);
        if($isRequest){
            $isRequest['sv_name'] = $this->supervisor->SVProfileById($isRequest['sv_id'])['sv_name'];
        }


        $dep_id = $studentProfile['dep_id'];

        $supervisors = $this->supervisor->getSVByCourse($dep_id);
        // Use reference (&) to modify the array directly
        foreach ($supervisors as &$sv) {
            $sv['user'] = $this->userModel->getUser($sv['user_id'])['user_id'];
            $sv['quota'] = $this->quota->getQuota($sv['sv_id'], getCurrentBatch()['batch_id']);
        }
//        var_dump($supervisors);
//        exit();
        return view('content/student/lecturerList', ["supervisors" => $supervisors, "isRequest" => $isRequest]);
    }

    public function undergraduateApplication()
    {
        $uid = user_id();
        $stuid = $this->student->getStudentByUserId($uid)['stu_id'];
        $applicationHistory = $this->application->getApplicationHistory($stuid);
        foreach ($applicationHistory as &$history) {
            $history['sv'] = $this->supervisor->SVProfileById($history['sv_id']);
        }
        unset($history);

        return view('content/student/stuApplication', ["history" => $applicationHistory]);
    }

    public function applicationDetail($id)
    {
        $resultById = $this->application->getResultById($id);
        $svname = $this->supervisor->SVProfileById($resultById['sv_id'])['sv_name'];
        $resultById['sv_name'] = $svname;
        return view('content/student/applicationDetail', ['result' => $resultById]);
    }

    public function lecturerDetail($id)
    {
        $SVProfile = $this->supervisor->SVProfileById($id);
        $useremail = $this->userModel->getUser($SVProfile['user_id'])['user_email'];
        return view('content/student/lecturerDetail', ['id' => $id, 'SVProfile' => $SVProfile, 'email' => $useremail]);
    }

    public function sendApplication()
    {
        $svid = $this->request->getVar('svid');
        $stu = $this->student->getStudentByUserId(user_id());
        $batch_id = getCurrentBatch()['batch_id'];
        $res = $this->application->addApplication($svid, $stu['stu_id'], $batch_id);
        $sv_contact_method = $this->supervisor->getCertainSVContact($svid);
        if ($res) {
            if(getRequestNoti()['email']){
                $this->sendNotification($sv_contact_method['email']);
            }
            if(getRequestNoti()['whatsapp']){
//                send whatsapp ...
            }
            return redirect()->to("/student/lecturer_list")->with("success", "Application sent!");
        } else {
            return redirect()->to("/student/lecturer_list")->with("error", "Application not sent!");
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
