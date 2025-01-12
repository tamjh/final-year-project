<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Student;
use App\Models\Supervisor;

class UsersModel extends Model
{
    protected $table            = 'user';
    protected $primaryKey       = 'user_id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_email', 'user_password', 'role_id'];

    public function findUser($email, $password)
    {
        $user = $this->where('user_email', $email)->first();
        
        if ($user && password_verify($password, $user['user_password'])) {
            return $user;
        }
        
        return false;
    }

    public function registerStudent($data){
        // print_r($data); 
        $res = $this->insert($data);
        if($res){
            return $res;
        }else{
            return "Register Failure";
        }
    }

    public function registerSV($data) {
        $res = $this->insert($data); // Perform the insert operation
        if ($res) {
            return $this->db->insertID(); // Return the primary key (insert ID)
        }
        return false; // Return false if the insert fails
    }

    public function getUser($id){
        $user = $this->where('user_id', $id)->first();
        return $user;
    }

    public function getStudent($id){
        $student = new Student();
        return $student->where('user_id', $id)->first();
    }

    public function getSupervisor($id){
        $sv = new Supervisor();
        return $sv->where('user_id', $id)->first();
    }

    public function updateUser($uid, $data)
    {
        return $this->where('user_id', $uid)->set($data)->update();
    }

    public function findUserById($id){
        return $this->where('user_id', $id)->first();
    }

    public function findUserByEmail($email){
        return $this->where('user_email', $email)->first();
    }

}
