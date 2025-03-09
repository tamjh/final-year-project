<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;
use App\Models\AcceptedStudent;
use App\Models\Supervisor;

class AcceptedStudentController extends BaseController
{
    private $sv, $acc;

    public function __construct(){
        $this->sv = new Supervisor();
        $this->acc = new AcceptedStudent();
    }

    public function index()
    {
        $uid = user_id();
        $sv_id = $this->sv->SVProfileByUserId($uid)['sv_id'];
        $batch = getCurrentBatch()['batch_id'];

        $allStudents = $this->acc->getAllStudents($sv_id, (int)$batch);
//        var_dump($allStudents);exit();
        return view('content/supervisor/acceptedStudent', ['students' => $allStudents]);
    }

}
