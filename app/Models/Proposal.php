<?php

namespace App\Models;

use CodeIgniter\Model;

class Proposal extends Model
{
    protected $table            = 'proposal';
    protected $primaryKey       = 'pro_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['pro_title', 'pro_description', 'pro_filePath', 'stu_id'];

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
    public function getProposal($stu_id)
    {
        return $this->where('stu_id', $stu_id)->first();
    }

    public function checkFile($stu_id)
    {
        return $this->select('pro_filePath')->where('stu_id', $stu_id)->first();
    }

    /**
     * CREATE
     */
    public function submitProposal($stu_id, $data)
    {
        $existingProposal = $this->getProposal($stu_id);
        if ($existingProposal) {
            return $this->where('stu_id', $stu_id)->update($existingProposal['pro_id'], $data);
        } else {
            $data['stu_id'] = $stu_id;
            return $this->insert($data);
        }
    }

    /**
     * DELETE
     */
    public function deleteProposal($stu_id)
    {
        return $this->where('stu_id', $stu_id)->set(['pro_filePath' => null])->update();
    }

}
