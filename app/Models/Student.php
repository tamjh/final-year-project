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
    protected $allowedFields    = ['user_id', 'stu_name', 'stu_matric', 'stu_phone', 'stu_cgpa', 'batch_id', 'dep_id'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function register($data){
        $res = $this->insert($data);
        if($res){
            return $res;
        }else{
            return "Register Failure";
        }
    }

    public function getUser($id){
        $user = new UsersModel();
        $student = $this->find($id);
        return $user->find($student['user_id']);
    }
}
