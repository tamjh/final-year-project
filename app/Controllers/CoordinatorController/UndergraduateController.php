<?php

namespace App\Controllers\CoordinatorController;

use App\Controllers\BaseController;

class undergraduateController extends BaseController
{
    public function index()
    {
        //step to get all student and non-sv student, then passing to view
//        ...


        return view('content/coordinator/undergraduateList');
    }


}
