<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Batch;
use App\Models\UsersModel;
use App\Models\Student;
use App\Validation\LoginValidation;
use App\Validation\RegisterValidation;
use Config\Services;

class LoginController extends BaseController
{
    public function index()
    {
        // Check if the user is already logged in
        if (session()->get('logged_in')) {
            // Get the user role from the session
            $role = session()->get('role_id');

            // Redirect based on the user role
            switch ($role) {
                case 1:
                    return redirect()->to('/coordinator');  // redirect to coordinator's page
                case 2:
                    return redirect()->to('/student');  // Redirect to student's page
                case 3:
                    return redirect()->to('/supervisor');  // Redirect to supervisor's page
                default:
                    return redirect()->to('/login')->with('errors', 'Invalid role.');
            }
        }

        // If not logged in, show the login page
        return view('login/login');
    }

    public function registerForm()
    {
        return view('login/register');
    }



    public function login()
    {
        $validation = \Config\Services::validation();
        $request = new LoginValidation();

        $userModel = new UsersModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userData = [
            'email' => $email,
            'password' => $password
        ];

        Services::validation()->setRules($request->getRules(), $request->getMessages());

        if (!Services::validation()->run($userData)) {
            return redirect()->back()->with('errors', Services::validation()->getErrors())->withInput();
        }
        $user = $userModel->findUser($email, $password);
        if ($user) {
            session()->set([
                'user_id' => $user['user_id'],
                'user_email' => $user['user_email'],
                'role_id' => $user['role_id'],
                'logged_in' => true,
            ]);
            // Redirect based on user role
            switch ($user['role_id']) {
                case 1:
                    return redirect()->to('/coordinator');
                case 2:
                    return redirect()->to('/student');
                case 3:
                    return redirect()->to('/supervisor');
                default:
                    return redirect()->to('/login')->with('errors', 'Invalid role.');
            }
        } else {
            return redirect()->back()->with('errors', 'Invalid email or password.')->withInput();
        }
    }

    public function logout()
    {
        session()->destroy();  // Correct way to destroy the session
        return redirect()->to('/login');  // Redirect to login page after logout
    }

    public function register()
    {
        if (getRegistrationLimit()) {
            $period = checkRegistrationPeriod();
            $currentDate = date('Y-m-d');
            $startDate = date('Y-m-d', strtotime($period['start']));
            $endDate = date('Y-m-d', strtotime($period['end']));

            if ($currentDate < $startDate || $currentDate > $endDate) {
                return redirect()->back()
                    ->with('errors', "The system is currently not accepting registrations.")
                    ->withInput();
            }
        }

        $validation = \Config\Services::validation();
        $request = new RegisterValidation();

        $userData = [
            'name' => $this->request->getPost('name'),
            'matric_number' => $this->request->getPost('matric_number'),
            'email' => $this->request->getPost('email'),
            'course' => $this->request->getPost('course'),
            'phone' => $this->request->getPost('phone'),
            'password' => $this->request->getPost('password'),
            'repassword' => $this->request->getPost('repassword'),
        ];
        Services::validation()->setRules($request->getRules(), $request->getMessages());

        if (!Services::validation()->run($userData)) {
            return redirect()->back()->with('errors', Services::validation()->getErrors())->withInput();
        }

        $user = new UsersModel();
        $batch = new Batch();
        $student = new Student();

        if($user->findUserByEmail($userData['email']) || $student->getStudentByMatric($userData['matric_number'])) {
            return redirect()->back()->with('errors', 'User already exists.')->withInput();
        }
        $userRegData = [
            'user_email' => $userData['email'],
            'user_password' => password_hash($userData['password'], PASSWORD_DEFAULT),
        ];
        $userId = $user->registerStudent($userRegData);

        $batch_id = $batch->getLatestBatch()['batch_id'];
        if (is_numeric($userId)) {
            $studentData = [
                'user_id' => $userId,
                'stu_name' => $userData['name'],
                'stu_matric' => strtoupper($userData['matric_number']),
                'stu_phone' => "60" .$userData['phone'],
                'dep_id' => $userData['course'],
                'batch_id' => $batch_id,
            ];

            $result = $student->register($studentData);
            if ($result === "Register Failure") {
                return redirect()->back()->with('errors', $result)->withInput();
            } else {
                return redirect()->to(base_url('/'));
            }
        } else {
            return redirect()->back()->with('errors', $userId)->withInput();
        }
    }
}
