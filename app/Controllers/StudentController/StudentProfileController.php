<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;
use App\Models\AcceptedStudent;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;
use App\Validation\ProfileValidation;
use CodeIgniter\Config\Services;

class StudentProfileController extends BaseController
{
    private $student, $user, $acc_student, $supervisor;

    public function __construct(){
        $this->student = new Student();
        $this->user = new UsersModel();
        $this->acc_student = new AcceptedStudent();
        $this->supervisor = new Supervisor();
    }
    public function studentProfile()
    {
        $id = user_id();
        $userProfile = $this->user->getUser($id);
        $studentProfile = $this->student->getStudentByUserId($id);
        $sv = $this->acc_student->checkAcceptedStudent($studentProfile['stu_id']);
        $data = [
            'email' => $userProfile['user_email'],
            'role' => $userProfile['role_id'],
            'name' => $studentProfile['stu_name'],
            'matric' => $studentProfile['stu_matric'],
            'phone' => $studentProfile['stu_phone'],
            'cgpa' => $studentProfile['stu_cgpa'],
            'department' => $studentProfile['dep_id'],
            'batch' => $this->student->getBatch($studentProfile['batch_id']),
            'avatarPath' => $userData['stu_avatarPath'] ?? 'default_user.jpg',
            'svName' => $sv['supervisor_name'] ?? null
        ];
        return view('content/student/profile', ['student' => $data]);
    }

    public function updateStudentAvatar()
    {
        print_r("Upload student avatar Testing");

        // Retrieve the uploaded file
        $avatar = $this->request->getFile('user_avatar');

        // Check if the file is valid and has not been moved
        if ($avatar->isValid() && !$avatar->hasMoved()) {
            helper('auth_helper');
            $uid = user_id();
            $imageName = "user_" . $uid . '_avatar' . '.' . $avatar->guessExtension();

            $student = new Student();

            // Check if the user already has an avatar
            $existingAvatar = $student->checkAvatar($uid);

            // Delete the old avatar if it exists and is not the default image
            if ($existingAvatar) {
                $oldPath = FCPATH . 'assets/image/user_avatar/' . $existingAvatar;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Move the new avatar to the desired location in the public folder
            $avatar->move(FCPATH . 'assets/image/user_avatar', $imageName);

            // Update the avatar path in the database
            if ($student->uploadsAvatar($imageName)) {
                return redirect()->back()->with('success', 'Image uploaded successfully');
            }
        }

        $data = ['errors' => 'The file is not a valid image. Please upload a valid image file.'];
        return view('content/student/profile', ['data' => $data]);
    }

    public function deleteStudentAvatar()
    {
        helper('auth_helper');
        helper('avatar_helper');
        $uid = user_id();
        $student = new Student();
        $existingAvatar = $student->checkAvatar($uid);
        if($student->deleteAvatar($uid)){
            $oldPath = FCPATH . 'assets/image/user_avatar/' . $existingAvatar;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
            return api_response(200, 'Avatar deleted successfully', ['avatar_url' => getAvatar($uid)]);
        }else{
            return api_response(200, 'failed...');
        }

    }


    public function updateStudentProfile()
    {
        helper('auth_helper');
        $uid = user_id();

        $validation = \Config\Services::validation();
        $request = new ProfileValidation();
        $raw_cgpa = $this->request->getPost('user_cgpa');
        //var_dump("Raw CGPA:", $raw_cgpa);
        $cgpa = floatval($raw_cgpa);
        //var_dump("Converted CGPA:", $cgpa);
        $userData = [
            'user_name' => $this->request->getPost('user_name'),
            'user_email' => $this->request->getPost('user_email'),
            'user_matric' => $this->request->getPost('user_matric'),
            'user_phone' => trim($this->request->getPost('user_phone')),
            'user_cgpa' => $cgpa ? number_format($cgpa, 2, '.', '') : '0.00'
        ];

        Services::validation()->setRules($request->getRules(), $request->getMessages());

        // Run the validation
        if (!Services::validation()->run($userData)) {
            // Return to the form with errors if validation fails
            return redirect()->back()->with('errors', Services::validation()->getErrors())->withInput();
        }

        // Capture the posted data for user and student profiles
        $user_data = [
            'user_email' => $userData['user_email'],
        ];

        $stu_data = [
            'stu_name' => $userData['user_name'],
            'stu_matric' => $userData['user_matric'],
            'stu_phone' => $userData['user_phone'],
            'stu_cgpa' => (float)$userData['user_cgpa']
        ];
        // Check if the student exists before updating
        $studentExists = $this->student->where('user_id', $uid)->first();
        if (!$studentExists) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        if (empty($stu_data) || empty($user_data)) {
            return redirect()->back()->with('error', 'No data to update');
        }

        // Update the profiles in the database
        $stu_res = $this->student->updateProfile($uid, $stu_data);
        $user_res = $this->user->updateUser($uid, $user_data);

        // Check if both updates were successful
        if ($stu_res && $user_res) {
            return redirect()->back()->with('success', 'Profile updated successfully');
        } else {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }

    public function updatePwd() {
        $newToken = csrf_hash();
        $uid = user_id();
        $pwd = $this->request->getPost('password');
        $user = $this->user->getUser($uid);
        $old_pwd = $user['user_password'];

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
        $this->user->updateUser($uid, ['user_password' => $password]);

        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'code' => 200,
                'message' => 'Update Successful',
                'data' => ['token' => $newToken]
            ]);
    }
}
