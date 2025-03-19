<?php

namespace App\Controllers;

use App\Models\Message;
use App\Models\ChatroomParticipate;

class ChatWebsocket extends Websocket
{
    protected $message;
    protected $chatParticipate;

    public function __construct()
    {
        parent::__construct();
        $this->message = new Message();
        $this->chatParticipate = new ChatroomParticipate();
    }

    // We don't need to override start() since we're using the parent method

    public function _auth($datas = null)
    {
        // Verify user has access to the chatroom
        if (!empty($datas->user_id) && !empty($datas->chatroom_id)) {
            // Check if user is a participant in the chatroom
            $isParticipant = $this->chatParticipate->where([
                'cr_id' => $datas->chatroom_id,
                'user_id' => $datas->user_id
            ])->first();

            return $isParticipant ? $datas->user_id : false;
        }

        return false;
    }

    public function _event($datas = null)
    {
        echo 'Event method triggered with data: ' . json_encode($datas) . PHP_EOL; // Debugging line

        if (!empty($datas->message) && !empty($datas->chatroom_id) && !empty($datas->sender_id)) {
            // Save the message to database
            $msgData = [
                'msg_content' => $datas->message,
                'msg_created_at' => date('Y-m-d H:i:s'),
                'sender_id' => $datas->sender_id,
                'cr_id' => $datas->chatroom_id
            ];

            $this->message->insert($msgData);

            // Broadcasting the message to all clients in the chatroom
            $ws = service('CodeigniterWebsocket');
            $ws->broadcast('chatroom_' . $datas->chatroom_id, json_encode([
                'sender_id' => $datas->sender_id,
                'message' => $datas->message,
                'timestamp' => $msgData['msg_created_at']
            ]));

            echo 'Message stored and broadcasted to chatroom ' . $datas->chatroom_id . PHP_EOL;
        } else {
            echo 'Invalid message data received' . PHP_EOL;
        }
    }
}