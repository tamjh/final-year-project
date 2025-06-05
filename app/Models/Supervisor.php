<?php

namespace App\Models;
use CodeIgniter\Model;

class Supervisor extends Model
{
    protected $table = 'supervisor';
    protected $primaryKey = 'sv_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['user_id', 'sv_name', 'sv_phone', 'department_id', 'sv_requirement', 'sv_avatarPath', 'sv_office'];

    protected bool $allowEmptyInserts = true;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    /**
     * CREATE
     */
    public function register($data)
    {
        $res = $this->insert($data);
        if($res){
            return $this->db->insertID();
        }
        return false;
    }

    /**
     * READ
     */
    public function SVProfileByUserId($uid)
    {
        return $this->where('user_id', $uid)->first();
    }

    public function SVProfileById($svid)
    {
        return $this->where('sv_id', $svid)->first();
    }

    public function getAllSV()
    {
        return $this->orderBy('department_id', 'desc')->orderBy('sv_name', 'desc')->findAll();
    }

    public function getAllSVPhone()
    {
        $svContact = $this->select("sv_id sv_phone");
        return $svContact;
    }

    public function getSVByCourse($dep_id)
    {
        $supervisors = $this->where("department_id", $dep_id)->findAll();
        return $supervisors;
    }

    public function checkAvatar($uid)
    {
        $avatar = $this->select('sv_avatarPath')->where('user_id', $uid)->first();
        return $avatar['sv_avatarPath'] ?? null;
    }

    public function getSupervisorsWithQuotaAndStudents($batch_id)
    {
        $sql = "
    SELECT 
        supervisor.sv_id,
        supervisor.sv_name,
        supervisor.sv_phone,
        supervisor.sv_office,
        supervisor.department_id,
        quota.qt_total,
        quota.qt_used,
        student.stu_id,
        student.stu_name,
        student.stu_matric
    FROM 
        supervisor
    LEFT JOIN 
        quota ON supervisor.sv_id = quota.sv_id AND quota.batch_id = ?
    LEFT JOIN 
        accepted_student ON supervisor.sv_id = accepted_student.sv_id AND accepted_student.batch_id = ?
    LEFT JOIN 
        student ON accepted_student.stu_id = student.stu_id
    WHERE 
        quota.batch_id = ?
    ORDER BY 
        department_id,
    CASE 
        WHEN supervisor.sv_name LIKE 'Dr.%' THEN 0
        WHEN supervisor.sv_name LIKE 'Miss.%' THEN 1
        WHEN supervisor.sv_name LIKE 'Madam.%' THEN 1
        WHEN supervisor.sv_name LIKE 'Prof.%' THEN 2
        WHEN supervisor.sv_name LIKE 'Sir.%' THEN 3
        WHEN supervisor.sv_name LIKE 'Ts.%' THEN 5
        ELSE 6
    END,
    supervisor.sv_name";

        // Ensure that you pass the correct number of parameters
        $query = $this->db->query($sql, [$batch_id, $batch_id, $batch_id]);
        // Return results
        $res = $query->getResult();

        return $res;
    }

    public function getAllSVContact(){
        $user = new UsersModel();
        $data = [];
        $svs =  $this->select('user_id, sv_phone')->findAll();

        foreach ($svs as $sv){
            $data[] = [
                'sv_email' => $user->where('user_id', $sv['user_id'])->findColumn('user_email'),
                'sv_phone' => $sv['sv_phone'],
            ];
        }
        return $data;
    }

    public function getCertainSVContact($sv_id){
        $user = new UsersModel();
        $svProfile = $this->SVProfileById($sv_id);
        $user_id = $svProfile['user_id'];
        $sv_email = $user->where('user_id', $user_id)->findColumn('user_email');
        $data = [
            'email' => $sv_email,
            'phone' => $svProfile['sv_phone'],
        ];

        return $data;
    }

    public function getSVByName($name){
        return $this->where('sv_name', $name)->findAll();
    }



    /**
     * UODATE
     */
    public function updateSVAvatar($avatarPath)
    {
        helper('auth_helper');
        $userId = user_id();
        $supervisor = $this->where('user_id', $userId)->first();

        if (!$supervisor) {
            return false;
        }

        $data = ['sv_avatarPath' => $avatarPath];

        return $this->update($supervisor['sv_id'], $data);
    }

    public function updateProfile($uid, $data)
    {
        return $this->where('user_id', $uid)->set($data)->update();
    }

    /**
     * DELETE
     */
    public function deleteAvatar($uid)
    {
        $builder = $this->builder();
        return $builder->where('user_id', $uid)
            ->update(['sv_avatarPath' => null]);
    }

}
