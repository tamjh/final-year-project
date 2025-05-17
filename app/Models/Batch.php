<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\Student;

class Batch extends Model
{
    protected $table            = 'batch';
    protected $primaryKey       = 'batch_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['start_year', 'end_year', 'semester'];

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


    /**
     * READ
     */
    public function getStudent($id){
        $student = new Student();
        $students = $student->where('batch_id', $id)->findAll();
        return $students;
    }

    public function getLatestBatch(){
        $res = $this->orderBy('end_year', 'desc')->orderBy('semester', 'desc')->first();

        return $res;
    }

    public function getBatch($id){
        $res = $this->where('batch_id', $id)->first();
        return $res['start_year']. "/" .$res['end_year'] . " Semester " . $res['semester'];
    }

    public function getAllBatch(){
        return $this->findAll();
    }

    /**
     * CREATE
     */
    public function createBatch(){
        $last_year = $this->orderBy('batch_id','desc')->limit(1)->first();
        $start_year = $last_year['start_year']++;
        $end_year = $last_year['end_year']++;

        $data = [
            'start_year' => $start_year,
            'end_year' => $end_year
        ];

        $res = $this->insert($data);
        return $res ? $res : "Error occur";
    }


}
