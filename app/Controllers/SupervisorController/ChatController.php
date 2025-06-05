<?php

namespace App\Controllers\SupervisorController;

use App\Controllers\BaseController;
use App\Models\Chatroom;
use App\Models\ChatroomParticipate;
use App\Models\Message;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;

class ChatController extends BaseController
{
    private $chatroom, $sv, $message, $chatParticipate, $user,$stu;

    public function __construct(){
        $this->chatroom = new Chatroom();
        $this->sv = new Supervisor();
        $this->message = new Message();
        $this->user = new UsersModel();
        $this->chatParticipate = new ChatroomParticipate();
        $this->stu = new Student();
    }

    public function index()
    {
        $session = session();
        

        log_message('debug', 'Chat page accessed. Session data: ' . print_r($session->get(), true));
        
        if (!$session->get('user_id')) {
            log_message('error', 'User not logged in attempting to access chat');
            return redirect()->to('/login');
        }

        $uid = $session->get('user_id');
        $sv_id = $this->sv->SVProfileByUserId($uid)['sv_id'];

        // Get all chatrooms with additional info
        $allChatroom = $this->chatroom->findAllChatroom($sv_id);



        return view('content/supervisor/chat', [
            'userId' => $session->get('user_id'),
            'userType' => $session->get('user_type'),
            'chatrooms' => $allChatroom
        ]);
    }

    public function stu_index()
    {
        $session = session();
        

        log_message('debug', 'Chat page accessed. Session data: ' . print_r($session->get(), true));
        
        if (!$session->get('user_id')) {
            log_message('error', 'User not logged in attempting to access chat');
            return redirect()->to('/login');
        }

        $uid = $session->get('user_id');
        $stu_id = $this->stu->getStudentByUserId($uid)['stu_id'];

        // Get all chatrooms with additional info
        $allChatroom = $this->chatroom->findAllChatroom($stu_id);



        return view('content/student/chat', [
            'userId' => $session->get('user_id'),
            'userType' => $session->get('user_type'),
            'chatrooms' => $allChatroom
        ]);
    }

    public function messages($chatroomId)
    {
        $uid = user_id();

        // Check if user is a participant
        $isParticipant = $this->chatParticipate->where([
            'cr_id' => $chatroomId,
            'user_id' => $uid
        ])->first();

        if (!$isParticipant) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Not authorized']);
        }

        // Get messages for this chatroom with sender information
        $messages = $this->message
            ->select('message.*, 
                     COALESCE(s.stu_name, sv.sv_name) as sender_name')
            ->join('student s', 's.user_id = message.sender_id', 'left')
            ->join('supervisor sv', 'sv.user_id = message.sender_id', 'left')
            ->where('message.cr_id', $chatroomId)
            ->orderBy('message.msg_created_at', 'ASC')
            ->findAll();

        // Format messages
        $formattedMessages = array_map(function($msg) {
            return [
                'id' => $msg['msg_id'],
                'chatroom_id' => $msg['cr_id'],
                'content' => $msg['msg_content'],
                'timestamp' => $msg['msg_created_at'],
                'sender' => [
                    'id' => $msg['sender_id'],
                    'name' => $msg['sender_name']
                ]
            ];
        }, $messages);

        return $this->response->setJSON([
            'status' => 'success',
            'messages' => $formattedMessages
        ]);
    }

    public function sendMessage()
    {
        $newToken = csrf_hash();

        $chatroomId = $this->request->getPost('chatroom_id');
        $message = $this->request->getPost('message');
        $userId = user_id();

        // Check if user is a participant
        $isParticipant = $this->chatParticipate->where([
            'cr_id' => $chatroomId,
            'user_id' => $userId
        ])->first();

        if (!$isParticipant) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Not authorized', "newToken" => $newToken]);
        }

        // Save message to database
        $msgData = [
            'msg_content' => $message,
            'msg_created_at' => date('Y-m-d H:i:s'),
            'sender_id' => $userId,
            'cr_id' => $chatroomId
        ];

        $this->message->insert($msgData);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Message sent', 'newToken' => $newToken]);
    }
}
