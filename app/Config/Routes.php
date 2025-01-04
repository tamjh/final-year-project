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
        $routes->post('deleteAnnouncement', [\App\Controllers\CoordinatorController\DashboardController::class, 'deletePost'], ['as' => 'deleteAnnouncement']);
// Optional parameter
        $routes->get('posting', 'CoordinatorController\DashboardController::newPost', ['as' => 'posting']);
        $routes->get('postingWithId/(:num)', 'CoordinatorController\DashboardController::newPost/$1   ', ['as' => 'postingWithId']);

        $routes->post('posting', [\App\Controllers\CoordinatorController\DashboardController::class, 'submitPost'], ['as' => 'submitPosting']);

//        student list module
        $routes->get('undergraduate_list', [\App\Controllers\CoordinatorController\undergraduateController::class, 'index'], ['as' => 'undergraduateList']);

//        supervisor list module
        $routes->get('lecturer_list', [\App\Controllers\CoordinatorController\LecturerController::class, 'index'], ['as' => 'coor_lecturerList']);
        $routes->post('create_single', [\App\Controllers\CoordinatorController\LecturerController::class, 'createSingle'], ['as' => 'createSingle']);
        $routes->post('create_batch', [\App\Controllers\CoordinatorController\LecturerController::class, 'createBatch'], ['as' => 'createBatch']);
    });

    // Routes for Student
    $routes->group('student', function ($routes) {
//        dashboard module
        $routes->get('/', 'Home::student', ['as' => 'studentHome']);
        //Display announcement
        $routes->get('announcement/(:num)', [\App\Controllers\StudentController\StudentAnnouncmentController::class, 'index'], ['as' => 'studentAnnouncement']);

//        profile module
        $routes->get('profile', [\App\Controllers\StudentController\StudentProfileController::class, 'studentProfile'] ,['as' => 'studentProfile']);
        $routes->post('update_student_avatar', [\App\Controllers\StudentController\StudentProfileController::class, 'updateStudentAvatar'], ['as' => 'updateStudentAvatar']);
        $routes->post('update_student_profile', [\App\Controllers\StudentController\StudentProfileController::class, 'updateStudentProfile'], ['as' => 'updateStudentProfile']);

//        proposal module
        $routes->get('proposal', [\App\Controllers\StudentController\ProposalController::class, 'index'], ['as' => 'proposal']);
        $routes->post('submit_proposal', [\App\Controllers\StudentController\ProposalController::class, 'submitProposal'], ['as' => 'submitProposal']);
        $routes->delete('delete_proposal', [\App\Controllers\StudentController\ProposalController::class, 'deleteProposal'], ['as' => 'deleteProposal']);

//        supervisor module / application module
        $routes->get('lecturer_list', [\App\Controllers\StudentController\ApplicationController::class, 'index'], ['as' => 'stu_lecturerList']);
        $routes->get('lecturer/(:num)', [\App\Controllers\StudentController\ApplicationController::class, 'lecturerDetail'], ['as' => 'lecturerDetail']);
        $routes->get('student_application', [\App\Controllers\StudentController\ApplicationController::class, 'undergraduateApplication'], ['as' => 'undergraduateApplication']);
        $routes->get('result', [\App\Controllers\StudentController\ApplicationController::class, 'applicationDetail'], ['as' => 'applicationDetail']);
    });

    // Routes for Supervisor
    $routes->group('supervisor', function ($routes) {
        //dashboard module
        $routes->get('/', 'Home::supervisor', ['as' => 'supervisorHome']);
        $routes->get('announcement/(:num)', [\App\Controllers\SupervisorController\SupervisorAnnouncementController::class, 'index'], ['as' => 'supervisorAnnouncement']);

        // profile module
        $routes->get('profile', [\App\Controllers\SupervisorController\SVProfileController::class, "svProfile"], ['as' => 'supervisorProfile']);
        $routes->post('update_sv_avatar', [\App\Controllers\SupervisorController\SVProfileController::class, "updateSVAvatar"], ['as' => 'updateSVAvatar']);
        $routes->post('update_sv_profile', [\App\Controllers\SupervisorController\SVProfileController::class, "updateSVProfile"], ['as' => 'updateSVProfile']);

        //application module
        $routes->get('application', [\App\Controllers\SupervisorController\SVApplicationController::class, 'index'], ['as' => 'applicationList']);
        $routes->get('stu/(:num)', [\App\Controllers\SupervisorController\SVApplicationController::class, 'studentDetail'], ['as' => 'studentDetail']);

        //accepted student
        $routes->get('accepted', [\App\Controllers\SupervisorController\AcceptedStudentController::class, 'index'], ['as' => 'acceptedStudentList']);
    });
});
