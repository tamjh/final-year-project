<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;
use App\Models\AcceptedStudent;
use App\Models\Application;
use App\Models\Chatroom;
use App\Models\ChatroomParticipate;
use App\Models\Proposal;
use App\Models\Quota;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;

class SVApplicationController extends BaseController
{
    private $supervisor, $application, $quota, $student, $proposal, $user, $accstu, $chatroom, $participate;

    public function __construct()
    {
        $this->supervisor = new Supervisor();
        $this->application = new Application();
        $this->quota = new Quota();
        $this->student = new Student();
        $this->proposal = new Proposal();
        $this->user = new UsersModel();
        $this->accstu = new AcceptedStudent();
        $this->chatroom = new Chatroom();
        $this->participate = new ChatroomParticipate();
    }

    public function index()
    {
        $batch_id = getCurrentBatch()['batch_id'];
        $user_id = user_id();
        $svid = $this->supervisor->SVProfileByUserId($user_id)['sv_id'];
        $applicationRequest = $this->application->getApplicationRequest($svid, $batch_id);

        $hasRejected = false;

        foreach ($applicationRequest as &$app) {
            $app['student'] = $this->student->getStudentByStuID($app['stu_id']);
            $app['proposal'] = $this->proposal->getProposal($app['stu_id']);

            $createdAt = date_create($app['app_create_at']);
            $now = date_create('now');
            $diff = date_diff($createdAt, $now);

            if ($diff->days >= 5) {
                $this->application->rejectApplication($app['app_id'], "Timeout! Please send application again.");
                $hasRejected = true;
            }
        }

        if ($hasRejected) {
            $applicationRequest = $this->application->getApplicationRequest($svid, $batch_id);
        }

        $svQuota = $this->quota->getQuota($svid, $batch_id);

        return view('content/supervisor/application', ['application' => $applicationRequest, 'quota' => $svQuota]);
    }




    public function studentDetail($app_id)
    {
        $application = $this->application->getApplicationById($app_id);
        $stu_id = $application['stu_id'];
        $student = $this->student->getStudentByStuID($stu_id);
        $student['app_id'] = $application['app_id'];
        $student['email'] = $this->user->getUser($student['user_id'])['user_email'];
        $student['proposal'] = $this->proposal->getProposal($stu_id);
        return view('content/supervisor/undergraduateDetails', ['student' => $student]);
    }

    public function applicationResult()
    {
        $newCsrfToken = csrf_hash();
        $id = user_id();
        $batch_id = getCurrentBatch()['batch_id'];
        $sv_id = $this->supervisor->SVProfileByUserId($id)['sv_id'];
        $result = $this->request->getJSON(true);
        if (!isset($result['result'], $result['data'])) {
            return api_response(400, 'Invalid request format')->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }
        $action = $result['result'];
        $data = $result['data'];
        $reason = $result['reason'] ?? null;

        $student_uid = [];
        $list = [];
        $app_ids = [];
        $student_ids = [];

        foreach ($data as $item) {
            if (!isset($item['app_id'], $item['stu_id'])) {
                continue; // Skip invalid entries
            }
            $app_ids[] = $item['app_id'];
            $student_ids[] = $item['stu_id'];
            $student = $this->student->getStudentByStuID($item['stu_id']);
            if ($student && isset($student['user_id'])) {
                $student_uid[] = $student['user_id'];
            }
            $list[] = [
                'stu_id' => $item['stu_id'],
                'sv_id' => $sv_id,
                'batch_id' => $batch_id,
            ];
        }

        if($action == 'accepted'){
            $chatroom = $this->chatroom->checkExists($sv_id, $batch_id);
            if(!empty($chatroom) && isset($chatroom['cr_id'])) {
                $cr_id = $chatroom['cr_id'];
            }else{
                $cr_id = $this->chatroom->createChatroom($sv_id, $batch_id);
                $this->participate->addUser($cr_id, $id);
            }
            if($this->accstu->addMultiple($list) &&
                $this->application->acceptApplication($sv_id, $app_ids) &&
                $this->quota->acceptStudent($sv_id, $batch_id, count($student_ids) &&
                    $this->participate->addMultipleUser($cr_id, $student_uid))) {
                $message = "success";
                $code = 200;
            }
            else{
                $message = "error";
                $code = 400;
            }
        }else{
            if($this->application->rejectMultiple($sv_id, $app_ids, $reason)) {
                $message = "success";
                $code = 200;
            }
            else{
                $message = "error";
                $code = 400;
            }
        }
        return api_response($code, $message, $data)->setHeader('X-CSRF-TOKEN', $newCsrfToken);
    }

    public function removeStudent()
    {
        $sv_profile = $this->supervisor->SVProfileByUserId(user_id());
        $sv_id = $sv_profile['sv_id'];
        $sv_name = $sv_profile['sv_name'];

        $newCsrfToken = csrf_hash(); // Get new CSRF token
        $result = $this->request->getJSON(true);
        $stu_id = $result['stu_id'];
        $stu_user_id = $this->student->getStudentByStuID($stu_id)['user_id'];
        $stu_email = $this->user->getUser($stu_user_id)['user_email'];
        $batch_id = $result['batch_id'];
        $reason = $result['reason'];
        $cr_id = $this->chatroom->checkExists($sv_id, $batch_id)['cr_id'];

        if($this->accstu->removeStudent($stu_id, $sv_id, $batch_id) &&
            $this->application->removeAccepted($stu_id, $sv_id, $batch_id, $reason) &&
            $this->quota->incrementQuota($sv_id, $batch_id) &&
            $this->participate->removeUser($cr_id, $stu_user_id)
        )
        {
            $this->sendRemoveNotification($stu_email, $reason, $sv_name);
            $message = "success";
            $code = 200;
        }else{
            $message = "error";
            $code = 400;
        }
        return api_response($code, $message, $result)->setHeader('X-CSRF-TOKEN', $newCsrfToken);
    }

    public function getAllStudent(){
        $newCsrfToken = csrf_hash();
        $batch_id = getCurrentBatch()['batch_id'];
        $all_student = $this->student->getAllStudentByBatch($batch_id);
        foreach ($all_student as &$student) {
            $student['supervisor'] = $this->accstu->checkAcceptedStudent($student['stu_id']);
        }

        return api_response(200, 'success', $all_student)->setHeader('X-CSRF-TOKEN', $newCsrfToken);
    }

    public function sendInterestEmail(){
        $uid = user_id();
        $sv_name = $this->supervisor->SVProfileByUserId($uid)['sv_name'];
        $sv_department_id = $this->supervisor->SVProfileByUserId($uid)['department_id'];
        $sv_department = getCertainDepartment($sv_department_id);

        $sv_info = [
            'name' => $sv_name,
            'department' => $sv_department,
        ];

        $data = $this->request->getJSON(true);
        $student_id = $data['stu_id'];

        $student_uid = $this->student->getStudentByStuID($student_id)['user_id'];
        $student_email = $this->user->getUser($student_uid)['user_email'];
        $this->sendNotification($student_email, $sv_info);

        return api_response(200, "success", $sv_info)->setHeader('X-CSRF-TOKEN', csrf_hash());
    }

    private function sendNotification($email, $sv_info) {
        $item = [
            'to' => $email,
            'message' => $sv_info['name'],
            'link' => base_url(),
            'view' => "email/interesting_noti"
        ];
        Service('queue')->push("notifications", "notification", $item);
    }

    private function sendRemoveNotification($email, $reason, $name) {
        $item = [
            'to' => $email,
            'message' => $reason,
            'name' => $name,
            'link' => base_url(),
            'view' => "email/remove_noti"
        ];
        Service('queue')->push("notifications", "notification", $item);
    }

    public function testingEmail(){
        Service('queue')->push("notifications", "notification", [
            'to' => 'jinhorngt@gmail.com',
            'message' => ['sv_name' => 'test', 'reason' => 'testing'],
            'link' => base_url(),
            'view' => 'email/remove_noti'
        ]);
    }
}
