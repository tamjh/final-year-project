<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;
use App\Models\AcceptedStudent;
use App\Models\Proposal;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;

class AcceptedStudentController extends BaseController
{
    private $sv, $acc, $student, $user, $proposal;

    public function __construct(){
        $this->sv = new Supervisor();
        $this->acc = new AcceptedStudent();
        $this->student = new Student();
        $this->user = new UsersModel();
        $this->proposal = new Proposal();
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

    public function updateStudent(){
        $newCsrfToken = csrf_hash();
        $data = $this->request->getJSON(true);
        $batch = $data['batch_id'];
        $uid = user_id();
        $sv_id = $this->sv->SVProfileByUserId($uid)['sv_id'];

        $allStudents = $this->acc->getAllStudents($sv_id, (int)$batch);

        // Use reference (&) to modify the original array elements
        foreach($allStudents as &$student) {
            $student['avatar_url'] = getAvatar($student['user_id'] ?? '', 'student');
        }
        // Always unset the reference after the loop
        unset($student);

        return api_response(200, 'success', $allStudents)->setHeader('X-CSRF-TOKEN', $newCsrfToken);
    }

    public function studentDetail($stu_id){
        $student = $this->student->getStudentByStuID($stu_id);
        $student['email'] = $this->user->getUser($student['user_id'])['user_email'];
        $student['proposal'] = $this->proposal->getProposal($stu_id);
        return view('content/supervisor/acceptedStudentDetail', ['student' => $student]);
    }

}
