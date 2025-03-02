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
        //step to get all student and non-sv student, then passing to view
//        ...

        $allStudents = $this->student->getAllStudent();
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


        return view('content/coordinator/undergraduateList', ['students' => $students]);
    }


}
