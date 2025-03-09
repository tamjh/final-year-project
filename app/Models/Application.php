<?php

namespace App\Models;

use CodeIgniter\Model;

class Application extends Model
{
    protected $table = 'application';
    protected $primaryKey = 'app_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['app_status', 'sv_id', 'stu_id', 'batch_id', 'app_rejected_reason'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    /**
     * APP_STATUS
     * pending
     * rejected
     * approved
     */

    /**
     * READ
     */
    public function checkApplicationNow($stuid)
    {
        return $this->where('stu_id', $stuid)
            ->whereIn('app_status', ['pending', 'accepted'])
            ->first();
    }

    public function getApplicationHistory($stuid)
    {
        return $this->where('stu_id', $stuid)->findAll();
    }

    public function getApplicationRequest($svid, $batch_id)
    {
        return $this->where(['sv_id' => $svid, 'batch_id' => $batch_id, "app_status" => "pending"])->findAll();
    }

    public function getResultById($app_id)
    {
        return $this->where('app_id', $app_id)->first();
    }

    /**
     * CREATE
     */
    public function addApplication($svid, $stuid, $batch_id)
    {

        $data = [
            'app_status' => 'pending',
            'sv_id' => $svid,
            'stu_id' => $stuid,
            'batch_id' => $batch_id
        ];

        if ($this->insert($data)) {
            return $this->insertID(); // Return the inserted ID
        } else {
            return false;
        }
    }

    /**
     * UPDATE
     */
    public function acceptApplication($sv_id, $stu_ids)
    {
        $data = [];

        foreach ($stu_ids as $stu_id) {
            $data[] = [
                'stu_id' => $stu_id,
                'sv_id' => $sv_id,
                'app_status' => 'accepted'
            ];
        }

        return $this->updateBatch($data, 'stu_id');
    }

        public function rejectApplication($app_id, $reason)
        {
            $data = [
                'app_status' => 'rejected',
                'app_rejected_reason' => $reason
            ];
            return $this->update($app_id, $data);
        }

    public function removeAccepted($stu_id, $sv_id, $batch_id, $reason)
    {
        return $this->where(['stu_id' => $stu_id, 'sv_id' => $sv_id, 'batch_id' => $batch_id])
            ->set(['app_status' => 'rejected', 'app_rejected_reason' => $reason])
            ->update();
    }

    public function rejectMultiple($svid, $stu_ids, $reason)
    {
        return $this->where('sv_id', $svid)
            ->whereIn('stu_id', $stu_ids)
            ->set(['app_rejected_reason' => $reason, 'app_status' => 'rejected'])
            ->update();
    }


}
