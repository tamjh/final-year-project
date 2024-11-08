<?php

namespace App\Models;

use CodeIgniter\Model;

class UsersModel extends Model
{
    protected $table            = 'user';
    protected $primaryKey       = 'user_id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_email', 'user_password']; 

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
}
