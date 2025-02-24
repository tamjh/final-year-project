<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;

class ApplicationController extends BaseController
{
    public function index()
    {
        helper("auth_helper");
        $userModel = new UsersModel();
        $student = new Student();
        $supervisor = new Supervisor();

        $studentProfile = $student->getStudentByUserId(user_id());
        $userProfile = $userModel->getUser(user_id());
        //var_dump($studentProfile);



        $dep_id = $studentProfile['dep_id'];

        $supervisors = $supervisor->getSVByCourse($dep_id);
        // Use reference (&) to modify the array directly
        foreach ($supervisors as &$sv) {
            $sv['user'] = $userModel->getUser($sv['user_id']);
        }
        return view('content/student/lecturerList', ["supervisors" => $supervisors]);
    }

    public function undergraduateApplication(){
        return view('content/student/stuApplication');
    }

    public function applicationDetail(){
        return view('content/student/applicationDetail');
    }

    public function lecturerDetail($id){
        $supervisor = new Supervisor();
        $usersModel = new UsersModel();
        $SVProfile = $supervisor->SVProfileById($id);
        $useremail = $usersModel->getUser($SVProfile['user_id'])['user_email'];
        print_r($SVProfile['sv_requirement']);
        return view('content/student/lecturerDetail', ['id' => $id, 'SVProfile' => $SVProfile, 'email' => $useremail]);
    }
}
