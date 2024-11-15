<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;
use App\Models\UsersModel;

class ProfileController extends BaseController
{
    public function profile()
    {
        $student = new UsersModel();
        $id = user_id();
        $studentData = $student->getStudent($id);

        $userData = $student->where('user_id', $id)->first();

        $data = [
            'email' => $userData['user_email'],
            'role' => $userData['role_id'],
            'name' => $studentData['stu_name'],
            'matric' => $studentData['stu_matric'],
            'phone' => $studentData['stu_phone'],
            'cgpa' => $studentData['stu_cgpa'],
            'department' => $studentData['dep_id'],
        ];

        return view('content/student/profile', ['student' => $data]);
    }

    public function updateAvatar()
    {
        //
        print_r("Upload avatar Testing");
    }

    public function updateProfile(){
        print_r("Upload profile Testing");
    }
}
