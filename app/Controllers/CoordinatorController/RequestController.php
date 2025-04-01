<?php

namespace App\Controllers\CoordinatorController;

use App\Controllers\BaseController;
use App\Models\Application;
use App\Models\Batch;
use App\Models\Student;
use App\Models\Supervisor;

class RequestController extends BaseController
{
    private $student, $sv, $app, $batch;

    public function __construct(){
        $this->student = new Student();
        $this->sv = new Supervisor();
        $this->app = new Application();
        $this->batch = new Batch();
    }

    public function index()
    {
        $batch_id = getCurrentBatch()['batch_id'];
        $res = $this->app->getAllRequest($batch_id);
        $batches = $this->batch->getAllBatch();
        return view('content/coordinator/request', ['requests' => $res, 'batches' => $batches]);
    }
}
