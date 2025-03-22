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

    public function checkAcceptedStudent($stu_id){
        return $this->select('supervisor.sv_name as supervisor_name, supervisor.sv_id')
            ->join('supervisor', 'accepted_student.sv_id = supervisor.sv_id') // INNER JOIN
            ->where('accepted_student.stu_id', $stu_id)
            ->first();
    }

    public function addMultiple($list){
        if(!empty($list)){
            return $this->insertBatch($list);
        }
        return false;
    }

    public function getAllStudents($sv_id, $batch_id) {
        return $this->table('accepted_student')
            ->select('accepted_student.*, student.*, proposal.pro_title') // Select relevant fields
            ->join('student', 'student.stu_id = accepted_student.stu_id') // Join with student table
            ->join('proposal', 'proposal.stu_id = student.stu_id', 'left') // Left join to include students even if they don't have a proposal
            ->where('accepted_student.sv_id', $sv_id)
            ->where('accepted_student.batch_id', $batch_id)
            ->findAll();
    }

    public function removeStudent($stu_id, $sv_id, $batch_id){
        return $this->where(['stu_id' => $stu_id, 'sv_id' => $sv_id, 'batch_id' => $batch_id])->delete();
    }



}
