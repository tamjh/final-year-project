<?php

use App\Models\Student;

function getAvatar($userId = null, $userRole = null)
{
    helper('auth_helper');

    // Use provided user ID or fallback to current user ID
    $uid = $userId ?? user_id();
    // Use provided user role or fallback to current user's role
    $role = $userRole ?? user_role();

    $avatarPath = '';

    // Check the role and fetch the avatar based on the role
    switch ($role) {
        case 'student':
            $studentModel = new \App\Models\Student();
            $user = $studentModel->select('stu_avatarPath')->where('user_id', $uid)->first();
            $avatarPath = $user['stu_avatarPath'] ?? 'default_user.jpg';
            if($avatarPath == ''){
                $avatarPath = 'default_user.jpg';
            }
            break;

        case 'supervisor':
            $supervisorModel = new \App\Models\Supervisor();
            $user = $supervisorModel->select('sv_avatarPath')->where('user_id', $uid)->first();
            $avatarPath = $user['sv_avatarPath'] ?? 'default_user.jpg';
            if($avatarPath == ''){
                $avatarPath = 'default_user.jpg';
            }
            break;

        default:
            $avatarPath = 'default_user.jpg'; // Fallback for undefined roles
    }

    // Return the appropriate URL or default avatar path
    if ($avatarPath !== 'none') {
        return base_url('assets/image/user_avatar/' . $avatarPath);
    }

    return null; // No avatar for admin, so return null
}
