<?php

namespace App\Controllers;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\WebSocket\WsConnection;
use CodeIgniter\Session\Session;
use Config\Services;

/**
 * @package   CodeIgniter WebSocket Library: Websocket Controller
 * @category  Libraries
 * @author    Taki Elias <taki.elias@gmail.com>
 * @license   http://opensource.org/licenses/MIT > MIT License
 * @link      https://github.com/takielias
 *
 * CodeIgniter WebSocket library. It allows you to make powerful realtime applications by using Ratchet Websocket
 */
class Websocket extends BaseController implements MessageComponentInterface
{
    /**
     * @var Config
     */
    protected $config;
    protected $clients;
    protected $chatrooms;
    protected $authorizedClients;
    protected $debug = true; // 启用调试

    public function __construct()
    {
        $this->config = config('CodeigniterWebsocket');
        $this->clients = new \SplObjectStorage;
        $this->chatrooms = [];
        $this->authorizedClients = new \SplObjectStorage;
    }

    protected function log($message)
    {
        if ($this->debug) {
            echo "[" . date('Y-m-d H:i:s') . "] " . $message . "\n";
            error_log($message);
        }
    }

    public function start()
    {
        echo "WebSocket server is starting...\n"; // Debug line
        $ws = service('CodeigniterWebsocket');
        $ws->set_callback('auth', array($this, '_auth'));
        $ws->set_callback('event', array($this, '_event'));
        $ws->run();
    }

    public function user($user_id = null)
    {
        return view('Websocket/websocket_message', array('user_id' => $user_id));
    }

    public function _auth($datas = null)
    {
        // Here you can verify everything you want to perform user login.

        return (!empty($datas->user_id)) ? $datas->user_id : false;
    }

    public function _event($datas = null)
    {
        // Here you can do everyting you want, each time message is received
        echo 'Hey ! I\'m an EVENT callback' . PHP_EOL;
    }

    protected function isAuthorized(ConnectionInterface $conn)
    {
        return $this->authorizedClients->contains($conn);
    }

    public function onOpen(ConnectionInterface $conn)
    {
        // Initialize client connection with empty data
        $this->clients->attach($conn, [
            'userId' => null,
            'chatroomId' => null,
            'authenticated' => false
        ]);

        // Parse query parameters to get session ID
        $queryString = $conn->httpRequest->getUri()->getQuery();
        parse_str($queryString, $queryParams);

        if (isset($queryParams['session_id'])) {
            // Log for debugging
            echo "Connection {$conn->resourceId} has session ID: {$queryParams['session_id']}\n";

            try {
                // Initialize CI4 session service
                $session = \Config\Services::session();

                // Try to resume session with provided ID
                $session->start($queryParams['session_id']);

                // Check if user is logged in
                $userId = $session->get('user_id');
                if ($userId) {
                    // Update client data with user info
                    $this->clients->offsetSet($conn, [
                        'userId' => $userId,
                        'chatroomId' => null,
                        'authenticated' => true
                    ]);

                    echo "User {$userId} authenticated via session\n";

                    // Inform client they're authenticated
                    $conn->send(json_encode([
                        'type' => 'authentication',
                        'status' => 'success',
                        'userId' => $userId
                    ]));
                } else {
                    echo "Session found but no user_id in session\n";

                    // Inform client authentication failed
                    $conn->send(json_encode([
                        'type' => 'authentication',
                        'status' => 'error',
                        'message' => 'No user found in session'
                    ]));
                }
            } catch (\Exception $e) {
                echo "Session error: " . $e->getMessage() . "\n";

                // Inform client about error
                $conn->send(json_encode([
                    'type' => 'authentication',
                    'status' => 'error',
                    'message' => 'Session error'
                ]));
            }
        } else {
            echo "No session ID provided for connection {$conn->resourceId}\n";

            // Inform client they need session ID
            $conn->send(json_encode([
                'type' => 'authentication',
                'status' => 'error',
                'message' => 'No session ID provided'
            ]));
        }

        echo "New connection! ({$conn->resourceId})\n";
    }

    public function onMessage(ConnectionInterface $from, $msg)
    {
        try {
            $data = json_decode($msg);
            echo "Received message: " . $msg . "\n";

            switch ($data->type) {
                case 'init':
                    $this->handleInit($from, $data);
                    break;

                case 'chat_message':
                    $this->handleChatMessage($from, $data);
                    break;

                case 'heartbeat':
                    $from->send(json_encode([
                        'type' => 'heartbeat_response',
                        'timestamp' => time()
                    ]));
                    break;
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage() . "\n";
        }
    }

    protected function handleInit($conn, $data)
    {
        // 存储用户信息
        $this->clients->offsetSet($conn, [
            'userId' => $data->userId,
            'chatroomId' => $data->chatroomId
        ]);

        // 将连接添加到聊天室
        if (!isset($this->chatrooms[$data->chatroomId])) {
            $this->chatrooms[$data->chatroomId] = new \SplObjectStorage;
        }
        $this->chatrooms[$data->chatroomId]->attach($conn);

        echo "User {$data->userId} joined chatroom {$data->chatroomId}\n";
    }

    protected function handleChatMessage($from, $data)
    {
        $chatroomId = $data->chatroomId;

        if (isset($this->chatrooms[$chatroomId])) {
            foreach ($this->chatrooms[$chatroomId] as $client) {
                $client->send(json_encode([
                    'type' => 'new_message',
                    'message' => [
                        'sender_id' => $data->userId,
                        'content' => $data->content,
                        'timestamp' => $data->timestamp
                    ]
                ]));
            }
        }
    }

    public function onClose(ConnectionInterface $conn)
    {
        $userData = $this->clients->offsetGet($conn);
        if ($userData && isset($userData['chatroomId'])) {
            $chatroomId = $userData['chatroomId'];
            if (isset($this->chatrooms[$chatroomId])) {
                $this->chatrooms[$chatroomId]->detach($conn);
            }
        }

        $this->clients->detach($conn);
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e)
    {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }
}