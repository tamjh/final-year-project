<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;
use App\Models\Announcement;

class StudentAnnouncmentController extends BaseController
{
    private $announcement;

    public function __construct(){
        $this->announcement = new Announcement();
    }

    public function index($id)
    {
        $data = $this->announcement->find($id);
        if (!empty($data['ann_detail'])) {
            require_once APPPATH . 'Libraries/Parsedown.php';
            $parsedown = new \Parsedown();

            // Convert markdown to HTML
            $data['ann_detail'] = nl2br($data['ann_detail']);
            $data['ann_detail'] = $parsedown->text($data['ann_detail']);
        }
        return view("content/student/announDetail", ["data" => $data]);
    }

}
