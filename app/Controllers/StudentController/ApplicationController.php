<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;

class ApplicationController extends BaseController
{
    public function index()
    {
        return view('content/student/lecturerList');
    }

    public function undergraduateApplication(){
        return view('content/student/stuApplication');
    }

    public function applicationDetail(){
        return view('content/student/applicationDetail');
    }

    public function lecturerDetail($id){
//        print_r($id);
        return view('content/student/lecturerDetail');
    }
}
