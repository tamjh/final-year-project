<?php

use App\Controllers\LoginController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->setAutoRoute(false);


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
    /**
     * ----------------------------------------------------
     *                    COORDINATOR                     |
     * ----------------------------------------------------
     */
    $routes->group('coordinator', function ($routes) {
        $routes->get('/', 'Home::coordinator', ['as' => 'coordinatorHome']);
        /***************************
         *  dashboard management
         * *************************
         */
        $routes->get('dashboard', [\App\Controllers\CoordinatorController\DashboardController::class, 'dashboard'], ['as' => 'coordinatorDashboard']);
        $routes->post('deleteAnnouncement', [\App\Controllers\CoordinatorController\DashboardController::class, 'deletePost'], ['as' => 'deleteAnnouncement']);
//          new post
        $routes->get('posting', 'CoordinatorController\DashboardController::newPost', ['as' => 'posting']);
        //  edit post
        $routes->get('postingWithId/(:num)', 'CoordinatorController\DashboardController::newPost/$1   ', ['as' => 'postingWithId']);
//          submit post
        $routes->post('posting', [\App\Controllers\CoordinatorController\DashboardController::class, 'submitPost'], ['as' => 'submitPosting']);
        $routes->get('testingres', [\App\Controllers\CoordinatorController\DashboardController::class, 'testingRes']);

        /***************************
         *  student management
         * *************************
         */
        $routes->get('undergraduate_list', [\App\Controllers\CoordinatorController\UndergraduateController::class, 'index'], ['as' => 'undergraduateList']);
        $routes->post('updateUndergraduateList', [\App\Controllers\CoordinatorController\UndergraduateController::class, 'updateUndergraduateList'], ['as' => 'updateUndergraduateList']);
        $routes->post('updateNonSVUndergraduateList', [\App\Controllers\CoordinatorController\UndergraduateController::class, 'updateNonSVUndergraduateList'], ['as' => 'updateNonSVUndergraduateList']);
        $routes->post('changeDepartment', [\App\Controllers\CoordinatorController\UndergraduateController::class, 'changeDepartment'], ['as' => 'changeDepartment']);
        $routes->post('create_single', [\App\Controllers\CoordinatorController\UndergraduateController::class, 'createSingle'], ['as' => 'createStuSingle']);
        $routes->post('create_batch', [\App\Controllers\CoordinatorController\UndergraduateController::class, 'createBatch'], ['as' => 'createStuBatch']);
        $routes->post('new_batch', [\App\Controllers\CoordinatorController\UndergraduateController::class, 'createNewBatch'], ['as' => 'newBatch']);

        /***************************
         *  supervisor management
         * *************************
         */
        $routes->get('lecturer_list', [\App\Controllers\CoordinatorController\LecturerController::class, 'index'], ['as' => 'coor_lecturerList']);
        $routes->post('create_sv_single', [\App\Controllers\CoordinatorController\LecturerController::class, 'createSingle'], ['as' => 'createSingle']);
        $routes->post('create_sv_batch', [\App\Controllers\CoordinatorController\LecturerController::class, 'createBatch'], ['as' => 'createBatch']);
        $routes->match(['get', 'post'], 'supervision', [\App\Controllers\CoordinatorController\LecturerController::class, 'supervision'], ['as' => 'supervision']);
        $routes->post('updateSupervision', [\App\Controllers\CoordinatorController\LecturerController::class, 'updateSupervision'], ['as' => 'updateSupervision']);
        $routes->post('updateSupervisorQuota', [\App\Controllers\CoordinatorController\LecturerController::class, 'updateQuota'], ['as' => 'updateQuota']);

        /***************************
         *  student request
         * *************************
         */
        $routes->get('request', [\App\Controllers\CoordinatorController\RequestController::class, 'index'], ['as' => 'request']);
        $routes->post('updateRequestBatch', [\App\Controllers\CoordinatorController\RequestController::class, 'updateRequestBatch'], ['as' => 'updateRequestBatch']);
        $routes->post('changeRequestStatus', [\App\Controllers\CoordinatorController\RequestController::class, 'changeRequestStatus'], ['as' => 'changeRequestStatus']);

        /**
         * Control
         */
        $routes->get('control', [\App\Controllers\CoordinatorController\SystemController::class, 'index'], ['as' => 'control']);
        $routes->post('update', [\App\Controllers\CoordinatorController\SystemController::class, 'updateToggle'], ['as' => 'update']);
        $routes->post('updateDate', [\App\Controllers\CoordinatorController\SystemController::class, 'updateDate'], ['as' => 'updateDate']);

        $routes->get("testingJson", [\App\Controllers\CoordinatorController\LecturerController::class, 'testingJson']);
    });

    /**
     * ----------------------------------------------------
     *                    STUDENT                         |
     * ----------------------------------------------------
     */
    $routes->group('student', function ($routes) {
        /***************************
         *  dashboard management
         * *************************
         */
        $routes->get('/', 'Home::student', ['as' => 'studentHome']);
        //Display announcement
        $routes->get('announcement/(:num)', [\App\Controllers\StudentController\StudentAnnouncmentController::class, 'index'], ['as' => 'studentAnnouncement']);

        /***************************
         *  profile management
         * *************************
         */
        $routes->get('profile', [\App\Controllers\StudentController\StudentProfileController::class, 'studentProfile'], ['as' => 'studentProfile']);
        $routes->post('update_student_avatar', [\App\Controllers\StudentController\StudentProfileController::class, 'updateStudentAvatar'], ['as' => 'updateStudentAvatar']);
        $routes->post('update_student_profile', [\App\Controllers\StudentController\StudentProfileController::class, 'updateStudentProfile'], ['as' => 'updateStudentProfile']);
        $routes->get('delete_student_avatar', [\App\Controllers\StudentController\StudentProfileController::class, 'deleteStudentAvatar'], ['as' => 'deleteStudentAvatar']);
        $routes->post('updatePwd', [\App\Controllers\StudentController\StudentProfileController::class, 'updatePwd'], ['as' => 'updatePwd']);
        /***************************
         *  proposal management
         * *************************
         */
        $routes->get('proposal', [\App\Controllers\StudentController\ProposalController::class, 'index'], ['as' => 'proposal']);
        $routes->post('submit_proposal', [\App\Controllers\StudentController\ProposalController::class, 'submitProposal'], ['as' => 'submitProposal']);
        $routes->delete('delete_proposal', [\App\Controllers\StudentController\ProposalController::class, 'deleteProposal'], ['as' => 'deleteProposal']);

        /*************************************************
         *  supervisor management / application module
         * **********************************************
         */
        $routes->get('lecturer_list', [\App\Controllers\StudentController\ApplicationController::class, 'index'], ['as' => 'stu_lecturerList']);
        $routes->get('lecturer/(:num)', [\App\Controllers\StudentController\ApplicationController::class, 'lecturerDetail'], ['as' => 'lecturerDetail']);
        $routes->get('student_application', [\App\Controllers\StudentController\ApplicationController::class, 'undergraduateApplication'], ['as' => 'undergraduateApplication']);
        $routes->get('result/(:num)', [\App\Controllers\StudentController\ApplicationController::class, 'applicationDetail'], ['as' => 'applicationDetail']);
        $routes->post('send_application', [\App\Controllers\StudentController\ApplicationController::class, 'sendApplication'], ['as' => 'sendApplication']);

        /********************************
         *  Chat
         * ******************************
         */
        $routes->get('chat', [\App\Controllers\StudentController\ChatController::class, 'index'], ['as' => 'stu_chat']);
        $routes->get('chat/messages/(:num)', [\App\Controllers\StudentController\ChatController::class, 'messages']);
        $routes->post('chat/sendStuMessage', [\App\Controllers\StudentController\ChatController::class, 'sendMessage'], ['as' => 'sendMessage']);
    });

    /**
     * ----------------------------------------------------
     *                    SUPERVISOR                      |
     * ----------------------------------------------------
     */
    $routes->group('supervisor', function ($routes) {
        /***************************
         *  dashboard management
         * *************************
         */
        $routes->get('/', 'Home::supervisor', ['as' => 'supervisorHome']);
        $routes->get('announcement/(:num)', [\App\Controllers\SupervisorController\SupervisorAnnouncementController::class, 'index'], ['as' => 'supervisorAnnouncement']);

        /***************************
         *  profile management
         * *************************
         */
        $routes->get('profile', [\App\Controllers\SupervisorController\SVProfileController::class, "svProfile"], ['as' => 'supervisorProfile']);
        $routes->post('update_sv_avatar', [\App\Controllers\SupervisorController\SVProfileController::class, "updateSVAvatar"], ['as' => 'updateSVAvatar']);
        $routes->post('update_sv_profile', [\App\Controllers\SupervisorController\SVProfileController::class, "updateSVProfile"], ['as' => 'updateSVProfile']);
        $routes->get('delete_sv_avatar', [\App\Controllers\SupervisorController\SVProfileController::class, 'deleteSVAvatar'], ['as' => 'deleteSVAvatar']);
        $routes->post('updateSVPwd', [\App\Controllers\SupervisorController\SVProfileController::class, 'updatePwd'], ['as' => 'updateSVPwd']);

        /***************************
         *  application management
         * *************************
         */
        $routes->get('application', [\App\Controllers\SupervisorController\SVApplicationController::class, 'index'], ['as' => 'applicationList']);
        $routes->get('stu/(:num)', [\App\Controllers\SupervisorController\SVApplicationController::class, 'studentDetail'], ['as' => 'studentDetail']);
        $routes->get('allStudent', [\App\Controllers\SupervisorController\SVApplicationController::class, 'getAllStudent'], ['as' => 'allStu']);
        $routes->post('result', [\App\Controllers\SupervisorController\SVApplicationController::class, 'applicationResult'], ['as' => 'result']);
        $routes->post('interested', [\App\Controllers\SupervisorController\SVApplicationController::class, 'sendInterestEmail'], ['as' => 'interested']);

        /********************************
         *  accepted student management
         * ******************************
         */
        $routes->get('accepted', [\App\Controllers\SupervisorController\AcceptedStudentController::class, 'index'], ['as' => 'acceptedStudentList']);
        $routes->get('stuInfo/(:num)', [\App\Controllers\SupervisorController\AcceptedStudentController::class, 'studentDetail'], ['as' => 'accStudentDetail']);
        $routes->post('remove', [\App\Controllers\SupervisorController\SVApplicationController::class, 'removeStudent'], ['as' => 'removeStudent']);
        $routes->post('updateStu', [\App\Controllers\SupervisorController\AcceptedStudentController::class, 'updateStudent'], ['as' => 'updateStudent']);
        $routes->get('testingremove', [\App\Controllers\SupervisorController\SVApplicationController::class, 'testingEmail']);
        /********************************
         *  Chat
         * ******************************
         */
        $routes->get('chat', [\App\Controllers\SupervisorController\ChatController::class, 'index'], ['as' => 'sv_chat']);
        $routes->get('chat/messages/(:num)', [\App\Controllers\SupervisorController\ChatController::class, 'messages']);
        $routes->post('chat/sendSvMessage', [\App\Controllers\SupervisorController\ChatController::class, 'sendMessage'], ['as' => 'sendSvMessage']);

    });

    // WebSocket 路由
    $routes->get('websocket', 'Websocket::start');
    $routes->cli('websocket/start', 'Websocket::start');
});
