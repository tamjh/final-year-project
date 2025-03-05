<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;

class AcceptedStudentController extends BaseController
{
    public function index()
    {
        return view('content/supervisor/acceptedStudent');
    }

}
