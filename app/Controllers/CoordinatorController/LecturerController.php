<?php

namespace App\Controllers\CoordinatorController;

use App\Controllers\BaseController;
use App\Jobs\Notification;
use App\Models\AcceptedStudent;
use App\Models\Quota;
use App\Models\Supervisor;
use App\Models\UsersModel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class LecturerController extends BaseController
{
    private $supervisor, $usermodel, $quota, $acc;

    public function __construct()
    {
        $this->supervisor = new Supervisor();
        $this->usermodel = new UsersModel();
        $this->quota = new Quota();
        $this->acc = new AcceptedStudent();
    }

    public function index()
    {

        $allSupervisors = $this->supervisor->getAllSV();
        $supervisors = [];

        foreach ($allSupervisors as $supervisor) {
            // Fetch user details for the supervisor
            $userDetails = $this->usermodel->getUser($supervisor['user_id']);
            $quota1 = $this->quota->getQuota($supervisor['sv_id'], getCurrentBatch()['batch_id']);

            // Merge supervisor details with user email
            $supervisors[] = [
//                'user_id' => $supervisor['user_id'],
//                'sv_id' => $supervisor['sv_id'],
                'name' => $supervisor['sv_name'],
                'email' => $userDetails['user_email'] ?? null,
                'phone' => $supervisor['sv_phone'],
                'office' => $supervisor['sv_office'],
                'department_id' => $supervisor['department_id'],
                'quota' => $quota1['qt_total'],
                'quota_used' => $quota1['qt_used'],
            ];
        }
        // Pass the data to the view
        return view('content/coordinator/lecturerList', ['supervisors' => $supervisors]);
    }


    public function createSingle()
    {
        $batch_id = getCurrentBatch()['batch_id'];
        $data = [
            'sv_name' => $this->request->getPost('sv_name'),
            'sv_phone' => $this->request->getPost('sv_phone'),
            'user_email' => $this->request->getPost('sv_email'),
            'dep_id' => $this->request->getPost('sv_department'),
            'sv_office' => $this->request->getPost('sv_office'),
            'quota_number' => $this->request->getPost('sv_quota')
        ];

        $temp_pwd = explode('@', $data['user_email'])[0];
        $temp_pwd = strtolower($temp_pwd);
        $temp_pwd = password_hash($temp_pwd, PASSWORD_DEFAULT);
        $userData = [
            'user_email' => trim($data['user_email']),
            'role_id' => 3,
            'user_password' => $temp_pwd
        ];

        $check_exist_user = $this->usermodel->findUserByEmail($userData['user_email']) || $this->supervisor->getSVByName($data['sv_name']);
        if ($check_exist_user) {
            return redirect()->back()->with('errors', 'Supervisor already exist');
        }


        $uid = $this->usermodel->registerPerson($userData);
        $svData = [
            'user_id' => $uid,
            'sv_name' => $data['sv_name'],
            'sv_phone' => $data['sv_phone'],
            'sv_office' => $data['sv_office'],
            'department_id' => $data['dep_id'],
        ];
        $sv_id = $this->supervisor->register($svData);
        $res = $this->quota->newSupervisor($sv_id, $batch_id, $data['quota_number']);
        if ($res) {
            return redirect()->back()->with('success', 'Supervisor created successfully');
        } else {
            return redirect()->back()->with('errors', 'Failed to create supervisor');
        }
    }

    public function createBatch()
    {
        $file = $this->request->getFile('sv_file');
        $errors = [];
        $skipped = [];

        if ($file->isValid() && !$file->hasMoved()) {
            // Get the file path to read from
            $filePath = $file->getTempName();

            try {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                $sheet = $spreadsheet->getActiveSheet();
                $data = $sheet->toArray();

                $batchData = [];
                for ($i = 3; $i < count($data); $i++) {
                    $row = $data[$i];
                    if (count($row) < 6) {  // Changed to 6 since we're checking up to qt_total (index 5)
                        continue; // Skip rows that don't have enough data
                    }

                    // Skip empty rows
                    if (empty($row[0])) {
                        continue;
                    }

                    $dep_id = 0;
                    if ($row[4] == 'BIS') {
                        $dep_id = 1;
                    } elseif ($row[4] == 'BIM') {
                        $dep_id = 2;
                    } elseif ($row[4] == 'BIW') {
                        $dep_id = 3;
                    } elseif ($row[4] == 'BIP') {
                        $dep_id = 4;
                    } elseif ($row[4] == 'BIT') {
                        $dep_id = 5;
                    } else {
                        $errors[] = "Row $i: Invalid department '{$row[4]}'";
                        continue;
                    }

                    $email = trim($row[1]);
                    $name = trim($row[0]);

                    // Validate email format
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = "Row $i: Invalid email format '{$email}'";
                        continue;
                    }

                    // Check if supervisor already exists by email or name
                    $userExists = $this->usermodel->findUserByEmail($email);
                    $svExists = $this->supervisor->getSVByName($name);

                    if ($userExists || $svExists) {
                        $skipped[] = "Row $i: Supervisor '$name' ($email) already exists";
                        continue;
                    }

                    $batchData[] = [
                        'sv_name' => $name,
                        'user_email' => $email,
                        'sv_phone' => "6".$row[2],
                        'sv_office' => $row[3],
                        'department_id' => $dep_id,
                        'qt_total' => $row[5],
                        'user_password' => password_hash(explode('@', strtolower($email))[0], PASSWORD_DEFAULT),
                    ];
                }

                // Handle case where all users already exist
                if (empty($batchData)) {
                    if (!empty($skipped)) {
                        return redirect()->back()
                            ->with('warnings', $skipped)
                            ->with('errors', 'No new supervisors were created - all supervisors in the file already exist');
                    }
                    return redirect()->back()->with('errors', 'No valid data found in the file');
                }

                // Insert valid data
                if ($this->insertBatch($batchData)) {
                    $message = count($batchData) . ' supervisors created successfully';

                    // Add warnings about skipped rows if any
                    if (!empty($skipped)) {
                        session()->setFlashdata('warnings', $skipped);
                    }

                    // Add errors about invalid rows if any
                    if (!empty($errors)) {
                        session()->setFlashdata('errors', $errors);
                    }

                    return redirect()->back()->with('success', $message);
                } else {
                    return redirect()->back()->with('errors', 'Failed to create supervisors');
                }
            } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
                return redirect()->back()->with('errors', 'Failed to load file: ' . $e->getMessage());
            }
        } else {
            return redirect()->back()->with('errors', 'No file uploaded or file is invalid');
        }
    }

    private function insertBatch(array $batchData)
    {
        $userData = [];
        foreach ($batchData as $data) {
            $userData[] = [
                'user_email' => $data['user_email'],
                'role_id' => 3,
                'user_password' => $data['user_password'],
            ];
        }

        $this->usermodel->insertBatch($userData);

        // Now prepare the supervisor data
        $svData = [];
        $batch_id = getCurrentBatch()['batch_id']; // Get current batch ID
        foreach ($batchData as $data) {
            $user = $this->usermodel->where('user_email', $data['user_email'])->first();

            if ($user) {
                $svData[] = [
                    'user_id' => $user['user_id'], // Assign the user ID
                    'sv_name' => $data['sv_name'],
                    'sv_phone' => $data['sv_phone'],
                    'sv_office' => $data['sv_office'],
                    'department_id' => $data['department_id'],
                ];
            }
        }

        $result = $this->supervisor->insertBatch($svData);

        // After inserting supervisors, set up quotas for each one
        if ($result) {
            $quotaData = [];
            foreach ($batchData as $data) {
                $user = $this->usermodel->where('user_email', $data['user_email'])->first();
                if ($user) {
                    $sv = $this->supervisor->where('user_id', $user['user_id'])->first();
                    if ($sv) {
                        $quotaData[] = [
                            'sv_id' => $sv['sv_id'],
                            'batch_id' => $batch_id,
                            'qt_total' => $data['qt_total'],
                            'qt_used' => 0 // Initialize with 0 used quota
                        ];
                    }
                }
            }

            if (!empty($quotaData)) {
                $this->quota->insertBatch($quotaData);
            }
        }

        return $result;
    }

    public function supervision()
    {
        $batch_id = getCurrentBatch()['batch_id'];

        // Fetch data from the database
        $data = $this->supervisor->getSupervisorsWithQuotaAndStudents($batch_id);

        // Format the data for DataTables
        $supervisors = []; // To store unique supervisors

        foreach ($data as $entry) {
            $sv_id = $entry->sv_id;

            // If supervisor is not in array, add it
            if (!isset($supervisors[$sv_id])) {
                $supervisors[$sv_id] = [
                    "sv_id" => $entry->sv_id,
                    "sv_name" => $entry->sv_name,
                    "sv_phone" => $entry->sv_phone,
                    "sv_office" => $entry->sv_office,
                    "department" => getCertainDepartment($entry->department_id),
                    "qt_total" => $entry->qt_total,
                    "qt_used" => $entry->qt_used,
                    "students" => [] // List of students under this supervisor
                ];
            }

            // If student is assigned, add them to the supervisor's list
            if ($entry->stu_id !== null) {
                $supervisors[$sv_id]["students"][] = [
                    "stu_id" => $entry->stu_id,
                    "stu_name" => $entry->stu_name,
                    "stu_matric" => strtoupper($entry->stu_matric)
                ];
            }
        }

// Convert associative array to indexed array
        $supervisors = array_values($supervisors);
        return view('content/coordinator/supervision', ['supervisors' => $supervisors]);
    }

    public function updateSupervision()
    {
        $newCsrfToken = csrf_hash(); // Get new CSRF token

        $batch_id = $this->request->getJSON(true)['batch_id'];
        $data = $this->supervisor->getSupervisorsWithQuotaAndStudents($batch_id);

        // Format the data for DataTables
        $supervisors = []; // To store unique supervisors

        foreach ($data as $entry) {
            $sv_id = $entry->sv_id;

            // If supervisor is not in array, add it
            if (!isset($supervisors[$sv_id])) {
                $supervisors[$sv_id] = [
                    "sv_id" => $entry->sv_id,
                    "sv_name" => $entry->sv_name,
                    "sv_phone" => $entry->sv_phone,
                    "sv_office" => $entry->sv_office,
                    "department" => getCertainDepartment($entry->department_id),
                    "qt_total" => $entry->qt_total,
                    "qt_used" => $entry->qt_used,
                    "students" => [] // List of students under this supervisor
                ];
            }

            // If student is assigned, add them to the supervisor's list
            if ($entry->stu_id !== null) {
                $supervisors[$sv_id]["students"][] = [
                    "stu_id" => $entry->stu_id,
                    "stu_name" => $entry->stu_name,
                    "stu_matric" => $entry->stu_matric
                ];
            }
        }
// Convert associative array to indexed array
        $supervisors = array_values($supervisors);
        return api_response(200, $batch_id, $supervisors)->setHeader('X-CSRF-TOKEN', $newCsrfToken);
    }

    public function updateQuota()
    {
        $new_csrf_token = csrf_hash();
        $res = $this->request->getJSON(true);
        if (!isset($res['sv_id'], $res['newQuota'], $res['batch_id'])) {
            return api_response(400, "Invalid input")->setHeader('X-CSRF-TOKEN', $new_csrf_token);
        }

        $sv_id = $res['sv_id'];
        $new_quota = $res['newQuota'];
        $batch_id = $res['batch_id'];
        log_message('debug', "Received data: sv_id=$sv_id, newQuota=$new_quota, batch_id=$batch_id");

        $result = $this->quota->updateQuota($sv_id, $new_quota, $batch_id);

        if ($result) {
            return api_response(200, "success")->setHeader('X-CSRF-TOKEN', $new_csrf_token);
        } else {
            return api_response(500, "Failed to update quota")->setHeader('X-CSRF-TOKEN', $new_csrf_token);
        }
    }

    public function testingJson()
    {
//        $value = getRegistrationLimit();
//        $period = checkRegistrationPeriod();
//        $start = $period['start'];
//        $end = $period['end'];
//        var_dump("Registration limit: $value, Start period: $start, End period: $end");


//        if(getAnnouncementNoti()['email']){
//            $item = [
//                'to' => "tamjinhorngdbb@gmail.com",
//                'message' => "testing 01",
//                'link' => base_url(),
//                'view' => "email/dashboard_noti"
//            ];
//            Service('queue')->push("notifications", "notification", $item);
//        }


        exit();
    }


}
