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
    public function svProfile()
    {
        $data = [];
        $id = user_id();
        $usersModel = new UsersModel();
        $userById = $usersModel->getUser($id);
        $sv = new Supervisor();
        $supervisorInfo = $sv->SVProfileByUserId($id);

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
//        print_r("Update SV Avatar testing");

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
        $sv = new Supervisor();
        $existingAvatar = $sv->checkAvatar($uid);
        if($sv->deleteAvatar($uid)){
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
        helper('auth_helper');
        $uid = user_id();
        $request = new svProfileValidation();
        $validation = \Config\Services::validation();

        // Retrieve the form fields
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

        // Run the validation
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

        // Proceed with profile update logic here
        $sv = new Supervisor();
        $user = new UsersModel();
        $sv_res = $sv->updateProfile($uid, $sv_data);
        $user_res = $user->updateUser($uid, $user_data);

        // Check if both updates were successful
        if ($sv_res && $user_res) {
            return redirect()->back()->with('success', 'Profile updated successfully');
        } else {
            return redirect()->back()->with('error', 'There was an error updating your profile. Please try again.');
        }
    }

}
