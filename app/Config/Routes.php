<?php

use App\Controllers\LoginController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', function () {
    return redirect()->to('/login');
});


$routes->group('', function ($routes) {
    $routes->get('login', [LoginController::class, 'index']);
    $routes->post('login', [LoginController::class, 'login']);
    $routes->get('register', [LoginController::class, 'registerForm'], ['as' => 'registerForm']);
    $routes->post('register', [LoginController::class, 'register'], ['as' => 'submitRegister']);
    $routes->get('logout', [LoginController::class, 'logout'], ['as' => 'logout']);
});

$routes->group('/', ['filter' => 'authGuard'], function ($routes) {
    // Routes for coordinator
    $routes->group('coordinator', function ($routes) {
        $routes->get('/', 'Home::coordinator', ['as' => 'coordinatorHome']);
//        dashboard module
        $routes->get('dashboard', [\App\Controllers\CoordinatorController\DashboardController::class, 'dashboard'], ['as' => 'coordinatorDashboard']);
        $routes->get('posting', [\App\Controllers\CoordinatorController\DashboardController::class, 'newPost'], ['as' => 'posting']);
        $routes->post('posting', [\App\Controllers\CoordinatorController\DashboardController::class, 'submitPost'], ['as' => 'submitPosting']);

//        student list module
        $routes->get('undergraduatelist', [\App\Controllers\CoordinatorController\undergraduateController::class, 'index'], ['as' => 'undergraduatelist']);

//        supervisor list module
        $routes->get('lecturerlist', [\App\Controllers\CoordinatorController\LecturerController::class, 'index'], ['as' => 'lecturerlist']);
    });

    // Routes for Student
    $routes->group('student', function ($routes) {
        $routes->get('/', 'Home::student', ['as' => 'studentHome']);
        $routes->get('profile', [\App\Controllers\StudentController\ProfileController::class, 'profile'] ,['as' => 'studentProfile']);
        $routes->post('update_avatar', [\App\Controllers\StudentController\ProfileController::class, 'updateAvatar'], ['as' => 'updateAvatar']);
        $routes->post('update_profile', [\App\Controllers\StudentController\ProfileController::class, 'updateProfile'], ['as' => 'updateProfile']);
    });

    // Routes for Supervisor
    $routes->group('supervisor', function ($routes) {
        $routes->get('/', 'Home::supervisor', ['as' => 'supervisorHome']);
    });
});
