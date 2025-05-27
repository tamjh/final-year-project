<?php

namespace App\Models;

use CodeIgniter\Model;

class Announcement extends Model
{
    protected $table            = 'announcement';
    protected $primaryKey       = 'ann_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ["ann_id", "ann_title", "ann_detail", "created_at", "ann_view"];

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
    public function getStudentAnnouncement(){
        $res = $this->whereIn("ann_view", [1, 3])->orderBy("created_at", "desc")->findAll();
        return $res;
    }

    public function getSupervisorAnnouncement(){
        $res = $this->whereIn("ann_view", [2,3])->orderBy("created_at", "desc")->findAll();
        return $res;
    }

    public function getAnnouncement(){
        $res = $this->orderBy('created_at', 'desc')->findAll();
        return $res;
    }

    public function selectAnnouncetion($id){
        $res = $this->find($id);
        return $res;
    }

    /**
     * CREATE
     */
    public function posting($data){
        return $this->insert($data);
    }


    /**
     * UPDATE
     */

    public function updateAnnouncement($id, $data){
        $data['created_at'] = date('Y-m-d H:i:s'); // 或使用 Time::now()，取决于你的版本
        return $this->update($id, $data);
    }

    /**
     * DELETE
     */
    public function deleteAnnouncement($id){
        return $this->where('ann_id', $id)->delete();
    }
}
