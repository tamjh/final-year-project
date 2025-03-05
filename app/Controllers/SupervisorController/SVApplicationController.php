<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;
use App\Models\AcceptedStudent;
use App\Models\Application;
use App\Models\Proposal;
use App\Models\Quota;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;

class SVApplicationController extends BaseController
{
    private $supervisor, $application, $quota, $student, $proposal, $user, $accstu;

    public function __construct()
    {
        $this->supervisor = new Supervisor();
        $this->application = new Application();
        $this->quota = new Quota();
        $this->student = new Student();
        $this->proposal = new Proposal();
        $this->user = new UsersModel();
        $this->accstu = new AcceptedStudent();
    }

    public function index()
    {
        $batch_id = getCurrentBatch()['batch_id'];
        $user_id = user_id();
        $svid = $this->supervisor->SVProfileByUserId($user_id)['sv_id'];
        $applicationRequest = $this->application->getApplicationRequest($svid, $batch_id);

        foreach ($applicationRequest as &$app) {
            $app['student'] = $this->student->getStudentByStuID($app['stu_id']);
            $app['proposal'] = $this->proposal->getProposal($app['stu_id']);

            $createdAt = date_create($app['app_create_at']);
            $now = date_create('now');
            $diff = date_diff($createdAt, $now);
            if ($diff->d == 0 && $diff->h == 0 && $diff->i == 0 && $diff->s == 0) {
                $this->application->rejectApplication($app['app_id'], "Timeout! Please send application again.");
            }
        }

        $svQuota = $this->quota->getQuota($svid, $batch_id);
    var_dump($applicationRequest);
//    exit();
        return view('content/supervisor/application', ['application' => $applicationRequest, 'quota' => $svQuota]);
    }


    public function studentDetail($stu_id)
    {
        $student = $this->student->getStudentByStuID($stu_id);

        $student['email'] = $this->user->getUser($student['user_id'])['user_email'];
        $student['proposal'] = $this->proposal->getProposal($stu_id);
        return view('content/supervisor/undergraduateDetails', ['student' => $student]);
    }

    public function applicationResult()
    {
        $newCsrfToken = csrf_hash(); // Get new CSRF token
        $id = user_id();
        $batch_id = getCurrentBatch()['batch_id'];
        $sv_id = $this->supervisor->SVProfileByUserId($id)['sv_id'];
        $result = $this->request->getJSON(true);
        $action = $result['result'];
        $data = $result['data'];
        $reason = $result['reason'];
        $student_ids = $data;
        $list = [];

        foreach ($student_ids as $i) {
            $list[] = [
                'stu_id' => $i,
                'sv_id' => $sv_id,
                'batch_id' => $batch_id,
            ];
        }
        if($action == 'accepted'){
            if($this->accstu->addMultiple($list) && $this->application->acceptApplication($sv_id, $student_ids) && $this->quota->acceptStudent($sv_id, $batch_id, count($student_ids))) {
                $message = "success";
                $code = 200;

            }
            else{
                $message = "error";
                $code = 400;
            }
        }else{
            if($this->application->rejectMultiple($sv_id, $student_ids, $reason)) {
                $message = "success";
                $code = 200;
            }
            else{
                $message = "error";
                $code = 400;
            }
        }

        return api_response($code, $message, $data)->setHeader('X-CSRF-TOKEN', $newCsrfToken);// Get new CSRF token
    }
}
