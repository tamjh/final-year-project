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

    /**
     * READ
     */
    public function getStudentByMatric($matric){
        return $this->where('stu_matric', $matric)->first();
    }

    public function getStudentByUserId($id){
        return $this->where('user_id', $id)->first();
    }

    public function getStudentByStuID($stuid){
        return $this->where('stu_id', $stuid)->first();
    }

    public function getBatch($id){
        $batch = new Batch();
        $batchData = $batch->getBatch($id);
        return $batchData;
    }

    public function checkAvatar($uid): ?string
    {
        $avatar = $this->select('stu_avatarPath')->where('user_id', $uid)->first();
        return $avatar['stu_avatarPath'] ?? null; // Return null if no avatar is found.
    }

    public function getAllStudentByBatch($batch_id){
        return $this->where('batch_id', $batch_id)->findAll();
    }

    public function getAllStudentContact($batch_id){

        $user = new UsersModel();
        $data = [];
        $students =  $this->select('user_id, stu_phone')
            ->where('batch_id', $batch_id)
            ->findAll();

        foreach ($students as $student){
            $data[] = [
                'stu_email' => $user->where('user_id', $student['user_id'])->findColumn('user_email'),
                'stu_phone' => $student['stu_phone'],
            ];
        }
        return $data;
    }

    /**
     * CREATE
     */

    public function register($data){
        $res = $this->insert($data);
        if($res){
            return $res;
        }else{
            return "Register Failure";
        }
    }

    /**
     * UPDATE
     */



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

    //update student profile
    public function updateProfile($uid, $data)
    {
        return $this->where('user_id', $uid)->set($data)->update();
    }

    public function updateDepartment($stu_id, $dep_id){
        return $this->where('stu_id', $stu_id)->set(['dep_id' => $dep_id])->update();
    }


    /**
     * DELETE
     */
    public function deleteAvatar($uid)
    {
        $builder = $this->builder();
        return $builder->where('user_id', $uid)
            ->update(['stu_avatarPath' => null]);
    }

    public function getAllNonSVByBatch($batch_id)
    {
        return $this->select('student.*')
            ->where('student.batch_id', $batch_id)
            ->join('accepted_student', 'student.stu_id = accepted_student.stu_id', 'left')
            ->where('accepted_student.stu_id', null) // Exclude students present in accepted_student
            ->findAll();
    }


}
