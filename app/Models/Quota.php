<?php

namespace App\Models;

use CodeIgniter\Model;

class Quota extends Model
{
    protected $table            = 'quota';
    protected $primaryKey       = 'qt_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ["qt_total", "qt_used", "sv_id", "batch_id"];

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
     * CREATE
     */
    public function newSupervisor($sv_id, $batch_id, $qt_total){
        return $this->insert(["sv_id" => $sv_id, "batch_id" => $batch_id, "qt_total" => $qt_total, "qt_used" => 0]);
    }


    /**
     * READ
     */
    public function getQuota($svid, $batchid){

        $res = $this->where(["sv_id" => $svid, "batch_id" => $batchid])->first();
        return $res;
    }

    public function getAllQuota($batch_id){
        return $this->where("batch_id", $batch_id)->findAll();
    }

    /**
     * UPDATE
     */
    public function updateQuota($svid, $quotaTotal, $batchId)
    {
        $data = ["qt_total" => $quotaTotal];

        $this->db->transStart(); // Start transaction
        $updated = $this->where(["sv_id" => $svid, "batch_id" => $batchId])
            ->set($data)
            ->update();
        $this->db->transComplete(); // Complete transaction

        // Log SQL query for debugging
        log_message('debug', $this->db->getLastQuery());

        return $updated;
    }


    public function incrementQuota($svid, $batchId){
        return $this->where(["sv_id" => $svid, "batch_id" => $batchId])
            ->set("qt_used", "qt_used-1", false)
            ->update();
    }

    public function acceptStudent($svid, $batchId, $numOfAccepted){
        $qt_used = $this->getQuota($svid, $batchId)['qt_used'];
        $qt_used_new = $qt_used + $numOfAccepted;
        return $this->where(["sv_id" => $svid, "batch_id" => $batchId])->set(['qt_used' => $qt_used_new])->update();
    }
}
