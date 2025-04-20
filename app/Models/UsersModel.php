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

    /**
     * READ
     */
    public function findUser($email, $password)
    {
        $user = $this->where('user_email', $email)->first();
        
        if ($user && password_verify($password, $user['user_password'])) {
            return $user;
        }
        
        return false;
    }

    public function getUser($id){
        return $this->where('user_id', $id)->first();
    }

    public function findUserByEmail($email){
        return $this->where('user_email', $email)->first();
    }

    /**
     * CREATE
     */
    public function registerStudent($data){
        // print_r($data); 
        $res = $this->insert($data);
        if($res){
            return $res;
        }else{
            return "Register Failure";
        }
    }

    public function registerPerson($data) {
        $res = $this->insert($data); // Perform the insert operation
        if ($res) {
            return $this->db->insertID(); // Return the primary key (insert ID)
        }
        return false; // Return false if the insert fails
    }


    /**
     * UPDATE
     */

    public function updateUser($uid, $data)
    {
        return $this->where('user_id', $uid)->set($data)->update();
    }



}
