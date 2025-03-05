<?php

namespace App\Models;

use CodeIgniter\Model;

class AcceptedStudent extends Model
{
    protected $table            = 'accepted_student';
    protected $primaryKey       = 'acc_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['acc_assignAt', 'stu_id', 'sv_id', 'batch_id'];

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

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function addSingle(){

    }

    public function addMultiple($list){
        if(!empty($list)){
            return $this->insertBatch($list);
        }
        return false;
    }
}
