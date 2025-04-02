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

    public function updateRequestBatch(){
        $newCsrfToken = csrf_hash(); // Get new CSRF token

        $req = $this->request->getJSON(true);
        $batch_id = $req['batch_id'];
        $dep_id = $req['dep_id'];

        log_message('debug', 'updateRequestBatch called with batch_id: ' . $batch_id . ', dep_id: ' . $dep_id);

        // Check if batch exists
        $batchExists = $this->batch->find($batch_id);
        if (!$batchExists) {
            log_message('error', 'Batch ID ' . $batch_id . ' not found');
        }

        $result = $this->app->getCourseRequest($batch_id, $dep_id);

        log_message('debug', 'Result count: ' . count($result));

        return api_response(200, "success", $result)->setHeader('X-CSRF-TOKEN', $newCsrfToken);
    }

    public function changeRequestStatus(){
        $newCsrfToken = csrf_hash();
        $req = $this->request->getJSON(true);
        $batch_id = $req['batch_id'];
        $stu_id = $req['stu_id'];
        $action = $req['action'];
        $app_id = $req['app_id'];

        switch ($action) {
            case "reconsider":
                return $this->changeReconsideredStatus($newCsrfToken, $stu_id, $batch_id, $app_id);
            case ("rejected" || "accepted"):
                return $this->changeReqResult($newCsrfToken, $stu_id, $batch_id, $action, $app_id);
            case "remove":
                return $this->changeRemoveStatus($newCsrfToken, $stu_id, $batch_id, $app_id);
            default:
                return api_response(200, "error", "Invalid action")->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }
    }

    private function changeReconsideredStatus($newCsrfToken, $stu_id, $batch_id, $app_id){
        $res = $this->app->backToPending($stu_id, $app_id);
        if($res){
            return api_response(200, "success", "pending")->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }else{
            return api_response(200, "error", $res)->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }
    }

    private function changeReqResult($newCsrfToken, $stu_id, $batch_id, $action, $app_id){
        if($action == "accepted"){
            return api_response(200, "success")->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }else{
            return api_response(200, "success")->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }
    }

    private function changeRemoveStatus($newCsrfToken, $stu_id, $batch_id, $app_id){
        return api_response(200, "success")->setHeader('X-CSRF-TOKEN', $newCsrfToken);
    }

}
