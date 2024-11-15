<?php

namespace App\Controllers\CoordinatorController;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function dashboard()
    {
        return view('content/coordinator/index');
    }

    public function newPost(){
        return view('content/coordinator/new_post');
    }

    public function submitPost(){
        $data = [
            'title' => $this->request->getPost('post-title'),
            'audience' => $this->request->getPost('post-audience'),
            'content' => $this->request->getPost('content'),
        ];

        return $this->response->setJSON(['success' => true, 'message' => 'Post created successfully', 'data' => $data]);
    }

    public function editPost(){
        print_r("Edit Post");
    }

    public function deletePost(){
        print_r("Delete Post");
    }
}
