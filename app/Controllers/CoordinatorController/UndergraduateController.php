<?php

namespace App\Controllers\CoordinatorController;

use App\Controllers\BaseController;
use App\Models\Batch;
use App\Models\Quota;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;

class undergraduateController extends BaseController
{
    private $student, $userModel, $batch, $sv, $quota;

    public function __construct(){
        $this->student = new Student();
        $this->userModel = new UsersModel();
        $this->batch = new Batch();
        $this->sv = new Supervisor();
        $this->quota = new Quota();
    }

    public function index()
    {
        $batch_id = getCurrentBatch()['batch_id'];
        //step to get all student and non-sv student, then passing to view
        $nonSvStudent = $this->student->getAllNonSVByBatch($batch_id);
        $non = [];
        foreach ($nonSvStudent as $student) {
            $userDetails = $this->userModel->getUser($student['user_id']);
            $non[] = [
                'user_id' => $student['user_id'],
                'stu_id' => $student['stu_id'],
                'name' => $student['stu_name'],
                'matric' => strtoupper($student['stu_matric']),
                'email' => $userDetails['user_email'],
                'phone' => $student['stu_phone'],
                'cgpa' => $student['stu_cgpa'],
                'department_id' => $student['dep_id'],
            ];
        }

        $allStudents = $this->student->getAllStudentByBatch($batch_id);
        $students = [];
        foreach ($allStudents as $student) {
            $userDetails = $this->userModel->getUser($student['user_id']);

            $students[] = [
                'user_id' => $student['user_id'],
                'stu_id' => $student['stu_id'],
                'name' => $student['stu_name'],
                'matric' => strtoupper($student['stu_matric']),
                'email' => $userDetails['user_email'],
                'phone' => $student['stu_phone'],
                'cgpa' => $student['stu_cgpa'],
                'department_id' => $student['dep_id'],
            ];
        }


        return view('content/coordinator/undergraduateList', ['students' => $students, 'non' => $non]);
    }


    public function updateUndergraduateList(){
        $newCsrfToken = csrf_hash(); // Get new CSRF token


        $res = $this->request->getJSON(true);
        $batch_id = $res['batch_id'];

        $allStudents = $this->student->getAllStudentByBatch($batch_id);
        $students = [];
        foreach ($allStudents as $student) {
            $userDetails = $this->userModel->getUser($student['user_id']);

            $students[] = [
                'user_id' => $student['user_id'],
                'stu_id' => $student['stu_id'],
                'name' => $student['stu_name'],
                'matric' => $student['stu_matric'],
                'email' => $userDetails['user_email'],
                'phone' => $student['stu_phone'],
                'cgpa' => $student['stu_cgpa'],
                'department_id' => getCertainDepartment($student['dep_id']),
            ];
        }

        return api_response(200, "", $students)->setHeader('X-CSRF-TOKEN', $newCsrfToken);
    }

    public function updateNonSVUndergraduateList(){
        $newCsrfToken = csrf_hash(); // Get new CSRF token
        $res = $this->request->getJSON(true);
        $batch_id = $res['batch_id'];

        $nonSvStudent = $this->student->getAllNonSVByBatch($batch_id);
        $non = [];
        foreach ($nonSvStudent as $student) {
            $userDetails = $this->userModel->getUser($student['user_id']);
            $non[] = [
                'user_id' => $student['user_id'],
                'stu_id' => $student['stu_id'],
                'name' => $student['stu_name'],
                'matric' => $student['stu_matric'],
                'email' => $userDetails['user_email'],
                'phone' => $student['stu_phone'],
                'cgpa' => $student['stu_cgpa'],
                'department_id' => $student['dep_id'],
            ];
        }

        return api_response(200, "", $non)->setHeader('X-CSRF-TOKEN', $newCsrfToken);

    }

    public function changeDepartment(){
        $newCsrfToken = csrf_hash();
        $res = $this->request->getJSON(true);
        $dep = $res['departmentId'];
        $stu = $res['studentId'];

        $result = $this->student->updateDepartment($stu, $dep);
        if($result){
            return api_response(200, "Update Success")->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }else{
            return api_response(500, "Update Failed")->setHeader('X-CSRF-TOKEN', $newCsrfToken);
        }
    }

    public function createSingle(){
        $batch_id = getCurrentBatch()['batch_id'];
        $name = $this->request->getPost('stu_name');
        $matric = $this->request->getPost('stu_matric');
        $email = $this->request->getPost('stu_email');
        $phone = $this->request->getPost('stu_phone');
        $dep_id = $this->request->getPost('stu_department');

        $userData = [
          'user_email' => $email,
          'role_id' => 2,
          'user_password' => password_hash($matric, PASSWORD_DEFAULT),
        ];


        $check_exist_user = $this->userModel->findUserByEmail($email) || $this->student->getStudentByMatric($matric);
        if ($check_exist_user) {
            return redirect()->back()->with('errors', 'Student already exist');
        }

        $user_id = $this->userModel->registerPerson($userData);

        $studentData = [
            'user_id' => $user_id,
            'stu_name' => $name,
            'stu_matric' => strtoupper($matric),
            'stu_phone' => '6'.$phone,
            'batch_id' => $batch_id,
            'dep_id' => $dep_id,
        ];

        $res = $this->student->register($studentData);
        if($res){
            return redirect()->back()->with('success', 'Supervisor created successfully');
        }else{
            return redirect()->back()->with('errors', 'Failed to create supervisor');
        }
    }

    public function createBatch(){
        $file = $this->request->getFile('stu_file');
        $errors = [];
        $skipped = [];

        // Validate the uploaded file
        if ($file->isValid() && !$file->hasMoved()) {
            // Get the file path to read from
            $filePath = $file->getTempName();

            try {
                // Use IOFactory to automatically detect the file type and load it
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);

                // Get active sheet and convert to array
                $sheet = $spreadsheet->getActiveSheet();
                $data = $sheet->toArray();

                $batchData = [];

                // Adjust the loop to start from row 4 (index 3, because arrays are 0-indexed)
                for ($i = 3; $i < count($data); $i++) {
                    $row = $data[$i];

                    // Check if the row has enough data (you can customize this based on your data structure)
                    if (count($row) < 5) {
                        continue; // Skip rows that don't have enough data
                    }

                    // Skip empty rows
                    if (empty($row[0]) || empty($row[1]) || empty($row[3])) {
                        continue;
                    }

                    $dep_id = 0;
                    // Set department id based on the 5th column (index 4)
                    if (strtoupper($row[4]) == 'BIS') {
                        $dep_id = 1;
                    } elseif (strtoupper($row[4]) == 'BIM') {
                        $dep_id = 2;
                    } elseif (strtoupper($row[4]) == 'BIW') {
                        $dep_id = 3;
                    } elseif (strtoupper($row[4]) == 'BIP') {
                        $dep_id = 4;
                    } elseif (strtoupper($row[4]) == 'BIT') {
                        $dep_id = 5;
                    } else {
                        $errors[] = "Row $i: Invalid department '{$row[4]}'";
                        continue;
                    }

                    $email = trim($row[1]);
                    $matric = strtoupper(trim($row[3]));
                    $name = trim($row[0]);

                    // Validate email format
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = "Row $i: Invalid email format '{$email}'";
                        continue;
                    }

                    // Check if user already exists by email or student by matric
                    $userExists = $this->userModel->findUserByEmail($email);
                    $studentExists = $this->student->getStudentByMatric($matric);

                    if ($userExists || $studentExists) {
                        $skipped[] = "Row $i: Student '$name' ($email / $matric) already exists";
                        continue;
                    }

                    $batchData[] = [
                        'stu_name' => $name,
                        'user_email' => $email,
                        'stu_phone' => '6'.$row[2],
                        'stu_matric' => $matric,
                        'batch_id' => getCurrentBatch()['batch_id'],
                        'department_id' => $dep_id,
                        'user_password' => password_hash($row[3], PASSWORD_DEFAULT),
                    ];
                }

                // Handle case where all students already exist
                if (empty($batchData)) {
                    if (!empty($skipped)) {
                        return redirect()->back()
                            ->with('warnings', $skipped)
                            ->with('errors', 'No new students were created - all students in the file already exist');
                    }
                    return redirect()->back()->with('errors', 'No valid data found in the file');
                }

                // Insert valid data
                if ($this->insertBatch($batchData)) {
                    $message = count($batchData) . ' students created successfully';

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
                    return redirect()->back()->with('errors', 'Failed to create students');
                }

            } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
                return redirect()->back()->with('errors', 'Failed to load file: ' . $e->getMessage());
            }
        } else {
            return redirect()->back()->with('errors', 'No file uploaded or file is invalid');
        }
    }
    public function createNewBatch(){
        $currentBatch = getCurrentBatch();
        $start_year = $currentBatch['start_year'];
        $end_year = $currentBatch['end_year'];
        $semester = $this->request->getPost('semester');

        $quota_total = $this->request->getPost('quota_total');

        $data = [
            'start_year' => $start_year,
            'end_year' => $end_year,
            'semester' => $semester,
        ];
        $batch_id = $this->batch->insert($data);
        if($batch_id){
            $svId = [];
            $all_sv = $this->sv->getAllSV();
            foreach ($all_sv as $sv) {
                $svId[] = [
                    'sv_id' => $sv['sv_id'],
                    'qt_total' => $quota_total,
                    'qt_used' => 0,
                    'batch_id' => $batch_id
                ];
            }
            $quota_res = $this->quota->insertBatch($svId);
            if($quota_res){
                return redirect()->back()->with('success', 'Batch created successfully');
            }else{
                return redirect()->back()->with('errors', 'Failed to create batch');
            }
        }else{
            return redirect()->back()->with('errors', 'Failed to create batch');
        }
    }

    private function insertBatch(array $batchData)
    {
        $userData = [];
        foreach ($batchData as $data) {
            $userData[] = [
                'user_email' => $data['user_email'],
                'role_id' => 2,
                'user_password' => $data['user_password'],
            ];
        }

        $this->userModel->insertBatch($userData);

        // Now prepare the student data
        $stuData = [];
        $batch_id = getCurrentBatch()['batch_id'];
        foreach ($batchData as $data) {
            $user = $this->userModel->where('user_email', $data['user_email'])->first();

            if ($user) {
                $stuData[] = [
                    'user_id' => $user['user_id'], // Assign the user ID
                    'stu_name' => $data['stu_name'],
                    'stu_phone' => $data['stu_phone'],
                    'stu_matric' => $data['stu_matric'],
                    'batch_id' => $data['batch_id'],
                    'dep_id' => $data['department_id'],
                ];
            }
        }

        $result = $this->student->insertBatch($stuData);
        return $result;
    }

}
