<?php

function getAnnouncementNoti(){
    $configPath = APPPATH.'config/config.json';
    $config = json_decode(file_get_contents($configPath), true);

    $data = [
        'email' => $config['notifications']['announcements']['email']['enabled'],
        'whatsapp' => $config['notifications']['announcements']['whatsapp']['enabled'],
    ];

    return $data;
}

function getRequestNoti(){
    $configPath = APPPATH.'config/config.json';
    $config = json_decode(file_get_contents($configPath), true);

    $data = [
        'email' => $config['notifications']['requests']['email']['enabled'],
        'whatsapp' => $config['notifications']['requests']['whatsapp']['enabled'],
    ];

    return $data;
}

function getRegistrationLimit(){
    $configPath = APPPATH.'config/config.json';
    $config = json_decode(file_get_contents($configPath), true);
    return $config['registration']['date-limits']['enabled'];
}

function checkRegistrationPeriod(){
    $configPath = APPPATH.'config/config.json';
    $config = json_decode(file_get_contents($configPath), true);

    $data = [
        "start" => $config['registration']['period']['start'],
        "end" => $config['registration']['period']['end'],
    ];
    return $data;
}