<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class StudentRouteController extends BaseController
{
    public function profile()
    {
        return view('student/profile');
    }
}
