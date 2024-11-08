<?php

function auth()
{
    return session();
}

function user()
{
    return auth()->get('user_email');
}

function user_id()
{
    return auth()->get('user_id');
}

function user_role()
{
    $role = auth()->get('role_id');
    switch ($role){
        case 1:
            return 'admin';
        case 2:
            return 'student';
        case 3:
            return 'supervisor';
        default:
            return 'Undefined User Role';
    }
}

function isLoggedIn()
{
    return auth()->get('logged_in') === true;
}
