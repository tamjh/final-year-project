<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;
use App\Models\Application;
use App\Models\Proposal;
use App\Models\Quota;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;

class SVApplicationController extends BaseController
{
    private $supervisor, $application, $quota, $student, $proposal, $user;

    public function __construct()
    {
        $this->supervisor = new Supervisor();
        $this->application = new Application();
        $this->quota = new Quota();
        $this->student = new Student();
        $this->proposal = new Proposal();
        $this->user = new UsersModel();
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

        return view('content/supervisor/application', ['application' => $applicationRequest, 'quota' => $svQuota]);
    }


    public function studentDetail($stu_id){
        $student = $this->student->getStudentByStuID($stu_id);

        $student['email'] = $this->user->getUser($student['user_id'])['user_email'];
        $student['proposal'] = $this->proposal->getProposal($stu_id);
        return view('content/supervisor/undergraduateDetails', ['student' => $student]);
    }
}
