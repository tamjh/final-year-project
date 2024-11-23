<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;
use App\Models\Supervisor;

class SVProfileController extends BaseController
{
    public function svProfile()
    {
        $sv = new Supervisor();
        $id = user_id();
        $data = $sv->SVProfile($id);
        return view("content/supervisor/profile", ["sv" => $data]);
    }

    public function updateSVAvatar(){
        print_r("Update SV Avatar testing");
    }

    public function updateSVProfile(){
        return api_response(200, 'success', ['data'=>'Update SV profile testing']);
    }
}
