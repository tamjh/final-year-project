<?php

namespace App\Models;

use App\Models\UsersModel;
use CodeIgniter\Model;

class Supervisor extends Model
{
    protected $table = 'supervisor';
    protected $primaryKey = 'sv_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['user_id', 'sv_name', 'sv_phone', 'department_id', 'sv_requirement', 'sv_avatarPath', 'sv_office'];

    protected bool $allowEmptyInserts = true;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    public function register($data){
        return $this->insert($data);
    }

    public function SVProfile($id)
    {
        $sv = new UsersModel();
        $svData = $sv->getSupervisor($id);
        $userData = $sv->getUser($id);

        $data = [
            'name' => $svData['sv_name'],
            'office' => $svData['sv_office'],
            'email' => $userData['user_email'],
            'phone' => $svData['sv_phone'],
            'dep' => $svData['department_id'],
            'sv_requirement' => $svData['sv_requirement'],
        ];

        return $data;
    }

    public function updateSVAvatar($avatarPath)
    {
        helper('auth_helper');
        $userId = user_id();
        $supervisor = $this->where('user_id', $userId)->first();

        if (!$supervisor) {
            return false;
        }

        $data = ['sv_avatarPath' => $avatarPath];

        return $this->update($supervisor['sv_id'], $data);
    }

    public function checkAvatar($uid)
    {
        $avatar = $this->select('sv_avatarPath')->where('user_id', $uid)->first();
        return $avatar['sv_avatarPath'] ?? null;
    }

    public function deleteAvatar($uid){
        $builder = $this->builder();
        return $builder->where('user_id', $uid)
            ->update(['sv_avatarPath' => null]);
    }

    public function updateProfile($uid, $data)
    {
        return $this->where('user_id', $uid)->set($data)->update();
    }

    public function getAllSV(){
        return $this->findAll();
    }

    public function getAllSVEmails(){
        $svs = $this->findAll();
        $user = new UsersModel();
        $svEmail = [];
        foreach ($svs as $sv) {
            $users = $user->getUser($sv['user_id']);
            $svEmail[] = $users['user_email'];
        }
        return $svEmail;
    }

}
