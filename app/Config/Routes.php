<?php

use App\Controllers\LoginController;
use CodeIgniter\Router\RouteCollection;
use App\Controllers\Testing;
use App\Controllers\Pages;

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
    });

    // Routes for Student
    $routes->group('student', function ($routes) {
        $routes->get('/', 'Home::student', ['as' => 'studentHome']);
    });

    // Routes for Supervisor
    $routes->group('supervisor', function ($routes) {
        $routes->get('/', 'Home::supervisor', ['as' => 'supervisorHome']);
    });
});
