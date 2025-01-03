<?php

namespace App\Controllers\CoordinatorController;

use App\Controllers\BaseController;
use App\Models\Announcement;

class DashboardController extends BaseController
{
    public function dashboard()
    {
        $announcement = new Announcement();
        $data = $announcement->getAnnouncement();
        require_once APPPATH . 'Libraries/Parsedown.php';
        $parsedown = new \Parsedown();
        foreach ($data as &$post) {
            $post['ann_detail'] = $parsedown->text($post['ann_detail']);
        }
        $length = count($data);
        return view('content/coordinator/index', ['post' => $data, 'length' => $length]);
    }

    public function studentDashboard(){
        $announcement = new Announcement();
        $data = $announcement->getStudentAnnouncement();
        require_once APPPATH . 'Libraries/Parsedown.php';
        $parsedown = new \Parsedown();
        foreach ($data as &$post) {
            $post['ann_detail'] = $parsedown->text($post['ann_detail']);
        }
        $length = count($data);
        return view('content/coordinator/index', ['post' => $data, 'length' => $length]);
    }

    public function newPost($id = null)
    {
        $action = "insert";
        $data = [];
        if ($id != null) {
            $action = "update";
            $announcement = new Announcement();
            $data = $announcement->selectAnnouncetion($id);
        }
        $announcementContent = $data['ann_detail'] ?? "";
        return view('content/coordinator/new_post', ['annContent' => $announcementContent, 'data' => $data, 'action' => $action]);
    }

    public function submitPost(){
//        $data = [
//            'title' => $this->request->getPost('post-title'),
//            'audience' => $this->request->getPost('post-audience'),
//            'content' => $this->request->getPost('content'),
//        ];
//
//        return $this->response->setJSON(['success' => true, 'message' => 'Post created successfully', 'data' => $data]);
        $data = [
            'ann_id' => $this->request->getPost('post_id'),
            'ann_title' => $this->request->getPost('post-title'),
            'ann_view' => $this->request->getPost('post-audience'),
            'ann_detail' => $this->request->getPost('content'),
        ];
        $action = $this->request->getPost('action');
        //semester 2 增加validation
        //。。。。。。。。。。。
        $announcement = new Announcement();

        if($action == "insert"){
            $announcement->updateAnnouncement($data['ann_id'], $data);
            return $this->response->setJSON(['success' => true, 'message' => 'Post updated successfully', 'data' => $data]);

        }else{
            $announcement->insert($data);
            return $this->response->setJSON(['success' => true, 'message' => 'Post created successfully', 'data' => $data]);
        }

    }

    public function editPost(){
        print_r("Edit Post");
    }

    public function deletePost(){
        $id = $this->request->getPost('ann_id');
        $announcement = new Announcement();
        $res = $announcement->deleteAnnouncement($id);
        if($res){
            return redirect()->back()->with('success', 'Post deleted successfully');
        }
    }


}

