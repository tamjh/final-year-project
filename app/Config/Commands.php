<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

class Commands extends BaseConfig
{
    public $commands = [
        'websocket:start' => \App\Commands\WebSocketServer::class,
    ];
}