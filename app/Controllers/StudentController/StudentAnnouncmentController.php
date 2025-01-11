<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;
use App\Models\Announcement;

class StudentAnnouncmentController extends BaseController
{
    public function index($id)
    {
        $ann = new Announcement();
        $data = $ann->find($id);

        // Ensure 'ann_detail' exists and then parse it
        if (!empty($data['ann_detail'])) {
            require_once APPPATH . 'Libraries/Parsedown.php';
            $parsedown = new \Parsedown();

            // Convert markdown to HTML
            $data['ann_detail'] = nl2br($data['ann_detail']);
            $data['ann_detail'] = $parsedown->text($data['ann_detail']);
        }

        // Pass parsed data to the view
        return view("content/student/announDetail", ["data" => $data]);
    }

}
