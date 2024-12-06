<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;

class SupervisorAnnouncementController extends BaseController
{
    public function index()
    {
        return view("content/supervisor/announDetail");
    }
}
