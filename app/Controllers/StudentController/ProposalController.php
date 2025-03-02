<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;
use App\Models\Proposal;
use App\Models\Student;

class ProposalController extends BaseController
{
    private $proposal, $student;

    public function __construct(){
        $this->proposal = new Proposal();
        $this->student = new Student();
    }

    public function index()
    {
        $stu_id = $this->student->getStudentByUserId(user_id())['stu_id'];
        $proposal = $this->proposal->getProposal($stu_id);

        if ($proposal === null) {
            $proposal = [
                'pro_title' => '',
                'pro_description' => '',
                'pro_filePath' => '',
            ];
        }

        return view('content/student/proposal', ['proposal' => $proposal]);
    }

    public function submitProposal()
    {
        $stu_id = $this->student->getStudentByUserId(user_id())['stu_id'];
        //拿到proposal file
        $file = $this->request->getFile('pro_filePath');

        // 创建data
        $data = [
            'pro_title' => $this->request->getPost('pro_title'),
            'pro_description' => $this->request->getPost('pro_description'),
        ];

        //如果有file
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if($file->getExtension() != 'pdf'){
                return redirect()->back()->with('errors', 'Please upload a PDF file');
            }
            //file的名字
            $fileName = "user_" . $stu_id . "_proposal.pdf";
            //增加data
            $data['pro_filePath'] = $fileName;

            // 检查之前有没有proposal
            $existingProposal = $this->proposal->checkFile($stu_id);
            //如果有
            if ($existingProposal && !empty($existingProposal['pro_filePath'])) {
                //删掉proposal

                $oldPath = FCPATH . 'assets/pdf/' . $existingProposal['pro_filePath'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
        }

        // 提交且成功
        if ($this->proposal->submitProposal($stu_id, $data)) {
            if (isset($fileName)) {
                $file->move(FCPATH . 'assets/pdf/', $fileName);
            }
            return redirect()->back()->with('success', 'Proposal submitted successfully');
        } else {
            //失败
            return redirect()->back()->with('error', 'Proposal submission failed, please try again');
        }
    }

    public function deleteProposal()
    {
        helper('auth_helper');
        $stu_id = user_id();

        $res = $this->proposal->deleteProposal($stu_id);
        if ($res) {
            $fileName = "user_" . $stu_id . "_proposal.pdf";
            $oldPath = FCPATH . 'assets/pdf/' . $fileName;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
            return redirect()->to('student/proposal')->with('success', 'Proposal deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Proposal deletion failed, please try again');
        }
    }

}
