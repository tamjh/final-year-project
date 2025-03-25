<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatroomParticipate extends Model
{
    protected $table            = 'chatroomparticipate';
    protected $primaryKey       = 'cp_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['cr_id', 'user_id'];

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

    public function addUser($cr_id, $user_id){
        return $this->insert(['cr_id' => $cr_id, 'user_id' => $user_id]);
    }

    public function addMultipleUser($cr_id, $id_list) {
        // 准备要插入的数据
        $data = [];
        foreach ($id_list as $user_id) {
            $data[] = [
                'cr_id' => $cr_id,
                'user_id' => $user_id
            ];
        }

        // 使用批量插入方法
        return $this->insertBatch($data);
    }

    public function removeUser($cr_id, $user_id) {
        $this->where('cr_id', $cr_id)
            ->where('user_id', $user_id);

        return $this->delete();
    }
}
