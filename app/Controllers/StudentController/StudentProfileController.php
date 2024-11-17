<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;
use App\Models\Student;
use App\Models\UsersModel;

class StudentProfileController extends BaseController
{
    // public function profile()
    // {
    //     $student = new UsersModel();
    //     $id = user_id();
    //     $studentData = $student->getStudent($id);

    //     $userData = $student->where('user_id', $id)->first();

    //     $data = [
    //         'email' => $userData['user_email'],
    //         'role' => $userData['role_id'],
    //         'name' => $studentData['stu_name'],
    //         'matric' => $studentData['stu_matric'],
    //         'phone' => $studentData['stu_phone'],
    //         'cgpa' => $studentData['stu_cgpa'],
    //         'department' => $studentData['dep_id'],
    //     ];

    //     return view('content/student/profile', ['student' => $data]);
    // }

    public function studentProfile(){
        $student = new Student();
        $id = user_id();
        $data = $student->studentProfile($id);

        return view('content/student/profile', ['student' => $data]);
    }

    public function updateStudentAvatar()
    {
        //
        print_r("Upload student avatar Testing");
    }

    public function updateStudentProfile(){
        print_r("Upload profile Testing");
    }
}
