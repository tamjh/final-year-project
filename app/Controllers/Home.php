<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function coordinator()
    {
        return view('content/coordinator/index');
    }

    public function student()
    {
        return view('content/student/index');
    }

    public function supervisor()
    {
        return view('content/supervisor/index');
    }
}
