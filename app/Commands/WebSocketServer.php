<?php
namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use App\Controllers\Websocket;

class WebSocketServer extends BaseCommand
{
    protected $group = 'Custom';
    protected $name = 'websocket:start';
    protected $description = 'Starts the WebSocket server';

    public function run(array $params)
    {
        $port = $params[0] ?? 8282; // Default to port 8282 if none specified

        // Create a proper WebSocket server with HTTP wrapper to have access to HTTP request data
        $server = IoServer::factory(
            new HttpServer(
                new WsServer(
                    new Websocket()
                )
            ),
            $port
        );

        CLI::write("WebSocket server running on port {$port}...", 'green');
        $server->run();
    }
}