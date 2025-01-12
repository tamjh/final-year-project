<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\UsersModel;

class Student extends Model
{
    protected $table            = 'student';
    protected $primaryKey       = 'stu_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'stu_name', 'stu_matric', 'stu_phone', 'stu_cgpa', 'batch_id', 'dep_id', 'stu_avatarPath'];

    protected bool $allowEmptyInserts = true;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    //add new student
    public function register($data){
        $res = $this->insert($data);
        if($res){
            return $res;
        }else{
            return "Register Failure";
        }
    }

    //get student's profile
    public function studentProfile($id){
        $student = new UsersModel();
        $studentData = $student->getStudent(user_id());
        $userData = $student->getUser(user_id());

        $data = [
            'email' => $userData['user_email'],
            'role' => $userData['role_id'],
            'name' => $studentData['stu_name'],
            'matric' => $studentData['stu_matric'],
            'phone' => $studentData['stu_phone'],
            'cgpa' => $studentData['stu_cgpa'],
            'department' => $studentData['dep_id'],
            'batch' => $this->getBatch($studentData['batch_id']),
            'avatarPath' => $userData['stu_avatarPath'] ?? 'default_user.jpg',
        ];

        return $data;
    }

    public function getBatch($id){
        $batch = new Batch();
        $batchData = $batch->getBatch($id);
        return $batchData;
    }

    public function uploadsAvatar($avatarPath)
    {
        helper('auth_helper');
        $userId = user_id(); // Assuming user_id() gets the current user's ID.
        $student = $this->where('user_id', $userId)->first();

        if (!$student) {
            return false;
        }

        $data = ['stu_avatarPath' => $avatarPath];
        return $this->update($student['stu_id'], $data);
    }

    public function deleteAvatar($uid)
    {
        $builder = $this->builder();
        return $builder->where('user_id', $uid)
            ->update(['stu_avatarPath' => null]);
    }

    public function checkAvatar($uid): ?string
    {
        $avatar = $this->select('stu_avatarPath')->where('user_id', $uid)->first();
        return $avatar['stu_avatarPath'] ?? null; // Return null if no avatar is found.
    }

    //update student profile
    public function updateProfile($uid, $data)
    {
        return $this->where('user_id', $uid)->set($data)->update();
    }

    public function getAllStudent(){
        return $this->findAll();
    }

    public function getAllStudentEmail(){
        $students = $this->findAll();
        $user = new UsersModel();
        $studentEmail = [];
        foreach ($students as $student) {
            $users = $user->getUser($student['user_id']);
            $studentEmail[] = $users['user_email'];
        }
        return $studentEmail;
    }

    public function getStudentByMatric($matric){
        return $this->where('stu_matric', $matric)->first();
    }
}
