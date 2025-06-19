<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;
use App\Validation\svProfileValidation;
use CodeIgniter\Config\Services;

class SVProfileController extends BaseController
{
    private $supervisor, $usermodel;

    public function __construct(){
        $this->supervisor = new Supervisor();
        $this->usermodel = new UsersModel();
    }

    public function svProfile()
    {
        $data = [];
        $id = user_id();

        $userById = $this->usermodel->getUser($id);

        $supervisorInfo = $this->supervisor->SVProfileByUserId($id);

        $data = [
            'name' => $supervisorInfo['sv_name'] ?? '',
            'office' => $supervisorInfo['sv_office'] ?? '',
            'email' => $userById['user_email'],
            'phone' => $supervisorInfo['sv_phone'] ?? '',
            'dep' => $supervisorInfo['department_id'] ?? '',
            'sv_requirement' => $supervisorInfo['sv_requirement'] ?? '',
        ];

        return view("content/supervisor/profile", ["sv" => $data, "svRequirement" => $data['sv_requirement'] ?? '']);
    }

    public function updateSVAvatar()
    {


        $avatar = $this->request->getFile('user_avatar');

        if ($avatar->isValid() && !$avatar->hasMoved()) {
            helper('auth_helper');
            $uid = user_id();
            $imageName = "user_" . $uid . '_avatar' . '.' . $avatar->guessExtension();

            $sv = new Supervisor();
            $existingAvatar = $sv->checkAvatar($uid);
            if ($existingAvatar) {
                $oldPath = FCPATH . 'assets/image/user_avatar/' . $existingAvatar;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $avatar->move(FCPATH . 'assets/image/user_avatar', $imageName);

            if ($sv->updateSVAvatar($imageName)) {
                return redirect()->back()->with('success', 'Image uploaded successfully');
            }
        }
        return redirect()->back()->withInput()->with('errors', 'The file is not a valid image. Please upload a valid image file.');
    }

    public function deleteSVAvatar(){
        helper('auth_helper');
        helper('avatar_helper');
        $uid = user_id();
        $existingAvatar = $this->supervisor->checkAvatar($uid);
        if($this->supervisor->deleteAvatar($uid)){
            $oldPath = FCPATH . 'assets/image/user_avatar/' . $existingAvatar;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
            return api_response(200, 'Avatar deleted successfully', ['avatar_url' => getAvatar($uid)]);
        }else{
            return api_response(200, 'failed...');
        }
    }

    public function updateSVProfile()
    {
        $uid = user_id();
        $request = new svProfileValidation();
        $validation = \Config\Services::validation();
        $editorContent = $this->request->getPost('editorContent');
        $userName = $this->request->getPost('user_name');
        $userEmail = $this->request->getPost('user_email');
        $userPhone = $this->request->getPost('user_phone');
        $userOffice = $this->request->getPost('user_office');

        $userData = [
            'user_name' => $userName,
            'user_email' => $userEmail,
            'user_office' => $userOffice,
            'user_phone' => $userPhone,
            'requirement' => $editorContent
        ];
        Services::validation()->setRules($request->getRules(), $request->getMessages());
        if (!Services::validation()->run($userData)) {
            // Return to the form with errors if validation fails
            return redirect()->back()->with('errors', Services::validation()->getErrors())->withInput();
        }

        $user_data = [
            'user_email' => $userData['user_email'],
        ];
        $sv_data = [
            'sv_name' => $userData['user_name'],
            'sv_office' => $userData['user_office'],
            'sv_phone' => $userData['user_phone'],
            'sv_requirement' => $userData['requirement'],
        ];
        $sv_res = $this->supervisor->updateProfile($uid, $sv_data);
        $user_res = $this->usermodel->updateUser($uid, $user_data);
        if ($sv_res && $user_res) {
            return redirect()->back()->with('success', 'Profile updated successfully');
        } else {
            return redirect()->back()->with('error', 'There was an error updating your profile. Please try again.');
        }
    }

    public function updatePwd() {
        $newToken = csrf_hash();
        $uid = user_id();
        $old = $this->request->getPost('oldpwd');

        $pwd = $this->request->getPost('password');
        $user = $this->usermodel->getUser($uid);
        $old_pwd = $user['user_password'];
        if($old === $old_pwd){
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'code' => 400,
                    'message' => 'Invalid old password',
                    'data' => ['token' => $newToken]
                ]);
        }
        if(password_verify($pwd, $old_pwd)) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'code' => 400,
                    'message' => 'Password cannot be same',
                    'data' => ['token' => $newToken]
                ]);
        }

        $password = password_hash($pwd, PASSWORD_DEFAULT);
        $this->usermodel->updateUser($uid, ['user_password' => $password]);

        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'code' => 200,
                'message' => 'Update Successful',
                'data' => ['token' => $newToken]
            ]);
    }

}
