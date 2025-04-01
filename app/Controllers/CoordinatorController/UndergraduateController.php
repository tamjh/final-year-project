<?php

namespace App\Controllers\CoordinatorController;

use App\Controllers\BaseController;
use App\Models\Student;
use App\Models\UsersModel;

class undergraduateController extends BaseController
{
    private $student, $userModel;

    public function __construct(){
        $this->student = new Student();
        $this->userModel = new UsersModel();
    }

    public function index()
    {
        $batch_id = getCurrentBatch()['batch_id'];
        //step to get all student and non-sv student, then passing to view
        $nonSvStudent = $this->student->getAllNonSVByBatch($batch_id);
        $non = [];
        foreach ($nonSvStudent as $student) {
            $userDetails = $this->userModel->getUser($student['user_id']);
            $non[] = [
                'user_id' => $student['user_id'],
                'stu_id' => $student['stu_id'],
                'name' => $student['stu_name'],
                'matric' => $student['stu_matric'],
                'email' => $userDetails['user_email'],
                'phone' => $student['stu_phone'],
                'cgpa' => $student['stu_cgpa'],
                'department_id' => $student['dep_id'],
            ];
        }

        $allStudents = $this->student->getAllStudentByBatch($batch_id);
        $students = [];
        foreach ($allStudents as $student) {
            $userDetails = $this->userModel->getUser($student['user_id']);

            $students[] = [
                'user_id' => $student['user_id'],
                'stu_id' => $student['stu_id'],
                'name' => $student['stu_name'],
                'matric' => $student['stu_matric'],
                'email' => $userDetails['user_email'],
                'phone' => $student['stu_phone'],
                'cgpa' => $student['stu_cgpa'],
                'department_id' => $student['dep_id'],
            ];
        }


        return view('content/coordinator/undergraduateList', ['students' => $students, 'non' => $non]);
    }


    public function updateUndergraduateList(){
        $newCsrfToken = csrf_hash(); // Get new CSRF token


        $res = $this->request->getJSON(true);
        $batch_id = $res['batch_id'];

        $allStudents = $this->student->getAllStudentByBatch($batch_id);
        $students = [];
        foreach ($allStudents as $student) {
            $userDetails = $this->userModel->getUser($student['user_id']);

            $students[] = [
                'user_id' => $student['user_id'],
                'stu_id' => $student['stu_id'],
                'name' => $student['stu_name'],
                'matric' => $student['stu_matric'],
                'email' => $userDetails['user_email'],
                'phone' => $student['stu_phone'],
                'cgpa' => $student['stu_cgpa'],
                'department_id' => getCertainDepartment($student['dep_id']),
            ];
        }

        return api_response(200, "", $students)->setHeader('X-CSRF-TOKEN', $newCsrfToken);
    }

    public function changeDepartment(){
        $newCsrfToken = csrf_hash();
        $res = $this->request->getJSON(true);
        $dep = $res['departmentId'];
        $stu = $res['studentId'];

        $result = $this->student->updateDepartment($stu, $dep);
        if($result){
            return api_response(200, "Update Success")->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }else{
            return api_response(500, "Update Failed")->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }
    }
}
