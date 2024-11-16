<?php

namespace App\Controllers\CoordinatorController;

use App\Controllers\BaseController;

class LecturerController extends BaseController
{
    public function index()
    {
        //get data about relationship student and lecturer

        return view('content/coordinator/lecturerList');
    }
}
