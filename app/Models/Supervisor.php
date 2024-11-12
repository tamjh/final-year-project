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

    public function getUser($id){
        $user = new UsersModel();
        $student = $this->find($id);
        return $user->find($student['user_id']);
    }

}
