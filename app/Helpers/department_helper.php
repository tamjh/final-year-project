<?php

function getDepartment(){

    $db = \Config\Database::connect();
    $builder = $db->table('department');
    $results = $builder->select('dep_id, dep_name')->get()->getResultArray();

    $departments = array_column($results, 'dep_name', 'dep_id');
    return $departments;
}