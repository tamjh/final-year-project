<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;

class StudentAnnouncmentController extends BaseController
{
    public function index()
    {
        return view("content/student/announDetail");
    }
}
