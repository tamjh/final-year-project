<?php

namespace App\Controllers;

use App\Models\Announcement;

class Home extends BaseController
{
    public function coordinator()
    {
        $announcement = new Announcement();
        $data = $announcement->getAnnouncement();
        require_once APPPATH . 'Libraries/Parsedown.php';
        $parsedown = new \Parsedown();
        foreach ($data as &$post) {
            $post['ann_detail'] = nl2br($post['ann_detail']);
            $post['ann_detail'] = $parsedown->text($post['ann_detail']);
        }
        $length = count($data);
        return view('content/coordinator/index', ['post' => $data, 'length' => $length]);
    }

    public function student()
    {
        $announcement = new Announcement();
        $data = $announcement->getStudentAnnouncement();

        // Use Parsedown for Markdown to HTML conversion
        require_once APPPATH . 'Libraries/Parsedown.php';
        $parsedown = new \Parsedown();

        // Convert Markdown to HTML in each post
        foreach ($data as &$post) {
            $post['ann_detail'] = nl2br($post['ann_detail']);
            $post['ann_detail'] = $parsedown->text($post['ann_detail']);
        }

        // Return view with posts and length directly calculated
        return view('content/student/index', [
            'posts' => $data,
            'length' => count($data)
        ]);
    }


    public function supervisor()
    {
        $announcement = new Announcement();
        $data = $announcement->getSupervisorAnnouncement();

        // Use Parsedown for Markdown to HTML conversion
        require_once APPPATH . 'Libraries/Parsedown.php';
        $parsedown = new \Parsedown();

        // Convert Markdown to HTML in each post
        foreach ($data as &$post) {
            $post['ann_detail'] = nl2br($post['ann_detail']);
            $post['ann_detail'] = $parsedown->text($post['ann_detail']);
        }

        // Return view with posts and length directly calculated
        return view('content/supervisor/index', [
            'posts' => $data,
            'length' => count($data)
        ]);    }
}
