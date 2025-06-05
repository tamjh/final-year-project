<?php

namespace App\Models;

use CodeIgniter\Model;

class Chatroom extends Model
{
    protected $table = 'chatroom';
    protected $primaryKey = 'cr_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['sv_id', 'batch_id'];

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


    public function checkExists($sv_id, $batch_id)
    {
        return $this->where(['sv_id' => $sv_id, 'batch_id' => $batch_id])->first();
    }

    public function createChatroom($sv_id, $batch_id)
    {
        // Validate inputs
        if (empty($sv_id) || empty($batch_id)) {
            throw new \InvalidArgumentException('Supervisor ID and Batch ID are required.');
        }

        // Insert the new chatroom into the database
        $this->insert(['sv_id' => $sv_id, 'batch_id' => $batch_id]);

        // Retrieve the primary key of the newly inserted record
        $cr_id = $this->db->insertID();

        // Return the primary key
        return $cr_id;
    }

    public function findAllChatroom($sv_id)
    {
        return $this->table('chatroom')
            ->select("chatroom.*, CONCAT(batch.start_year, '/', batch.end_year) AS year, batch.semester AS semester, COUNT(chatroomparticipate.cr_id) AS participant_count")
            ->join('batch', 'batch.batch_id = chatroom.batch_id')
            ->join('chatroomparticipate', 'chatroom.cr_id = chatroomparticipate.cr_id', 'left') // Use 'left' join to include chatrooms with no participants
            ->where('chatroom.sv_id', $sv_id)
            ->orderBy('chatroom.batch_id', 'ASC')
            ->groupBy('chatroom.cr_id')
            ->findAll();
    }

    public function findChatroom($sv_id, $batch_id)
    {
        return $this->table('chatroom')
            ->select("chatroom.*, CONCAT(batch.start_year, '/', batch.end_year) AS year, COUNT(chatroomparticipate.cr_id) AS participant_count")
            ->join('batch', 'batch.batch_id = chatroom.batch_id')
            ->join('chatroomparticipate', 'chatroom.cr_id = chatroomparticipate.cr_id', 'left')
            ->where(['chatroom.sv_id' => $sv_id, 'chatroom.batch_id' => $batch_id])
            ->groupBy('chatroom.cr_id')
            ->first();

    }

    


}
