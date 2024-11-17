<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\UsersModel;

class Supervisor extends Model
{
    protected $table            = 'supervisor';
    protected $primaryKey       = 'sv_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'sv_name', 'sv_phone', 'department_id', 'sv_requirement'];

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

    public function SVProfile($id){
        $sv = new UsersModel();
        $svData = $sv->getSupervisor($id);
        $userData = $sv->getUser($id);

        $data = [
            'name' => $svData['sv_name'],
            'office' => $svData['sv_office'],
            'email' => $userData['user_email'],
            'phone' => $svData['sv_phone'],
            'dep' => $svData['department_id']
        ];

        return $data;
    }

}
