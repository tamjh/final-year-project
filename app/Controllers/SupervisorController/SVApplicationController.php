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

        $hasRejected = false; // 用于检查是否有 reject 发生

        foreach ($applicationRequest as &$app) {
            $app['student'] = $this->student->getStudentByStuID($app['stu_id']);
            $app['proposal'] = $this->proposal->getProposal($app['stu_id']);

            $createdAt = date_create($app['app_create_at']); // 申请提交时间
            $now = date_create('now'); // 当前时间
            $diff = date_diff($createdAt, $now); // 计算时间差

            // 如果距离 `created_at` 超过 5 天，则自动拒绝申请
            if ($diff->days >= 5) {
                $this->application->rejectApplication($app['app_id'], "Timeout! Please send application again.");
                $hasRejected = true; // 标记有数据被更新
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
        $student['proposal'] = $this->proposal->getProposal($app_id);
        return view('content/supervisor/undergraduateDetails', ['student' => $student]);
    }

    public function applicationResult()
    {
        $newCsrfToken = csrf_hash();
        $id = user_id();
        $batch_id = getCurrentBatch()['batch_id'];
        $sv_id = $this->supervisor->SVProfileByUserId($id)['sv_id'];
        $result = $this->request->getJSON(true);

        // Validate input
        if (!isset($result['result'], $result['data'])) {
            return api_response(400, 'Invalid request format')->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }

        $action = $result['result'];
        $data = $result['data']; // This should be an array of {app_id: x, stu_id: y}
        $reason = $result['reason'] ?? null;

        // Prepare data structures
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

            // Get student user_id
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
                // create new chatroom
                $cr_id = $this->chatroom->createChatroom($sv_id, $batch_id);
                // add supervisor to new chatroom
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
        $sv_id = $this->supervisor->SVProfileByUserId(user_id())['sv_id'];
        $newCsrfToken = csrf_hash(); // Get new CSRF token
        $result = $this->request->getJSON(true);
        $stu_id = $result['stu_id'];
        $stu_user_id = $this->student->getStudentByStuID($stu_id)['user_id'];
        $batch_id = $result['batch_id'];
        $reason = $result['reason'];
        $cr_id = $this->chatroom->checkExists($sv_id, $batch_id)['cr_id'];
        if($this->accstu->removeStudent($stu_id, $sv_id, $batch_id) &&
            $this->application->removeAccepted($stu_id, $sv_id, $batch_id, $reason) &&
            $this->quota->incrementQuota($sv_id, $batch_id) &&
            $this->participate->removeUser($cr_id, $stu_user_id)
        )
        {
            $message = "success";
            $code = 200;
        }else{
            $message = "error";
            $code = 400;
        }
        return api_response($code, $message, $result)->setHeader('X-CSRF-TOKEN', $newCsrfToken);
    }
}
