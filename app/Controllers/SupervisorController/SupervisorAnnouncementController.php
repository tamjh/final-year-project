<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;
use App\Models\Announcement;

class SupervisorAnnouncementController extends BaseController
{
    public function index($id)
    {
        $ann = new Announcement();
        $data = $ann->find($id);

        // Ensure 'ann_detail' exists and then parse it
        if (!empty($data['ann_detail'])) {
            require_once APPPATH . 'Libraries/Parsedown.php';
            $parsedown = new \Parsedown();

            $data['ann_detail'] = nl2br($data['ann_detail']);

            // Convert markdown to HTML
            $data['ann_detail'] = $parsedown->text($data['ann_detail']);
        }
        return view("content/supervisor/announDetail", ["data" => $data]);
    }
}
