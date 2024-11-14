<?php

function getDepartment(){

    $db = \Config\Database::connect();
    $builder = $db->table('department');
    $results = $builder->select('dep_id, dep_name')->get()->getResultArray();

    $departments = array_column($results, 'dep_name', 'dep_id');
    return $departments;
}

function getCertainDepartment($id) {
    $db = \Config\Database::connect();
    $builder = $db->table('department');
    
    $results = $builder->where('dep_id', $id)->get()->getResultArray();
    
    if (count($results) > 0) {
        return $results[0]['dep_name'];
    } else {
        return 'Department not found';
    }
}
