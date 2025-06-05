<?php

namespace App\Controllers\StudentController;

use App\Controllers\BaseController;
use App\Models\AcceptedStudent;
use App\Models\Chatroom;
use App\Models\ChatroomParticipate;
use App\Models\Message;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\UsersModel;
use Exception;

class ChatController extends BaseController
{
    private $chatroom, $stu, $message, $chatParticipate, $user, $accStu;

    public function __construct(){
        $this->chatroom = new Chatroom();
        $this->stu = new Student();
        $this->message = new Message();
        $this->user = new UsersModel();
        $this->chatParticipate = new ChatroomParticipate();
        $this->accStu = new AcceptedStudent();
    }

    public function index()
    {
        try {
            // 检查用户是否登录
            if (!user_id()) {
                log_message('error', 'User not logged in attempting to access chat');
                return redirect()->to('/login');
            }

            $uid = user_id();
            $chatroom = null;
            
            // 获取学生信息
            $stu = $this->stu->getStudentByUserId($uid);
            
            if (!$stu) {
                log_message('error', 'Student not found for user ID: ' . $uid);
                return view('content/student/chat', [
                    'userId' => user_id(),
                    'userType' => user_role(),
                    'chatroom' => null,
                    'error' => 'Student profile not found'
                ]);
            }

            $stu_id = $stu['stu_id'];
            $batch_id = $stu['batch_id'];
            
            // 检查学生是否被接受
            $sv = $this->accStu->checkAcceptedStudent($stu_id);
            
            if ($sv !== null && isset($sv['sv_id'])) {
                $sv_id = $sv['sv_id'];
                try {
                    $chatroom = $this->chatroom->findChatroom($sv_id, $batch_id);
                } catch (Exception $e) {
                    log_message('error', 'Error finding chatroom: ' . $e->getMessage());
                    $chatroom = null;
                }
            }

            return view('content/student/chat', [
                'userId' => user_id(),
                'userType' => user_role(),
                'chatroom' => $chatroom,
            ]);
            
        } catch (Exception $e) {
            log_message('error', 'Error in ChatController::index(): ' . $e->getMessage());
            return view('content/student/chat', [
                'userId' => user_id(),
                'userType' => user_role(),
                'chatroom' => null,
                'error' => 'An error occurred while loading the chat'
            ]);
        }
    }

    public function messages($chatroomId)
    {
        try {
            $uid = user_id();

            // 验证输入
            if (!$chatroomId || !is_numeric($chatroomId)) {
                return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid chatroom ID']);
            }

            // Check if user is a participant
            $isParticipant = $this->chatParticipate->where  ([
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
                        'name' => $msg['sender_name'] ?? 'Unknown'
                    ]
                ];
            }, $messages);

            return $this->response->setJSON([
                'status' => 'success',
                'messages' => $formattedMessages
            ]);
            
        } catch (Exception $e) {
            log_message('error', 'Error in ChatController::messages(): ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Server error']);
        }
    }

    public function sendMessage()
    {
        try {
            $newToken = csrf_hash();

            $chatroomId = $this->request->getPost('chatroom_id');
            $message = $this->request->getPost('message');
            $userId = user_id();

            // 验证输入
            if (!$chatroomId || !$message || !$userId) {
                return $this->response->setJSON([
                    'status' => 'error', 
                    'message' => 'Missing required fields',
                    'newToken' => $newToken
                ]);
            }

            // Check if user is a participant
            $isParticipant = $this->chatParticipate->where([
                'cr_id' => $chatroomId,
                'user_id' => $userId
            ])->first();

            if (!$isParticipant) {
                return $this->response->setJSON([
                    'status' => 'error', 
                    'message' => 'Not authorized',
                    'newToken' => $newToken
                ]);
            }

            // Save message to database
            $msgData = [
                'msg_content' => trim($message),
                'msg_created_at' => date('Y-m-d H:i:s'),
                'sender_id' => $userId,
                'cr_id' => $chatroomId
            ];

            $result = $this->message->insert($msgData);
            
            if (!$result) {
                return $this->response->setJSON([
                    'status' => 'error', 
                    'message' => 'Failed to send message',
                    'newToken' => $newToken
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success', 
                'message' => 'Message sent',
                'newToken' => $newToken
            ]);
            
        } catch (Exception $e) {
            log_message('error', 'Error in ChatController::sendMessage(): ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error', 
                'message' => 'Server error',
                'newToken' => csrf_hash()
            ]);
        }
    }
}