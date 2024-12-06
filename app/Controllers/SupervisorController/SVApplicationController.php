<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;

class SVApplicationController extends BaseController
{
    public function index()
    {
        return view('content/supervisor/application');
    }

    public function studentDetail(){
        return view('content/supervisor/undergraduateDetails');
    }
}
