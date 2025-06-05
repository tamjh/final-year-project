<?php

function getAnnouncementNoti(){
    $configPath = WRITEPATH.'config/config.json';
    $config = json_decode(file_get_contents($configPath), true);

    $data = [
        'email' => $config['notifications']['announcements']['email']['enabled'],
    ];

    return $data;
}

function getRequestNoti(){
    $configPath = WRITEPATH.'config/config.json';
    $config = json_decode(file_get_contents($configPath), true);

    $data = [
        'email' => $config['notifications']['requests']['email']['enabled'],
    ];

    return $data;
}

function getRegistrationLimit(){
    $configPath = WRITEPATH.'config/config.json';
    $config = json_decode(file_get_contents($configPath), true);
    return $config['registration']['date-limits']['enabled'];
}

function checkRegistrationPeriod(){
    $configPath = WRITEPATH.'config/config.json';
    $config = json_decode(file_get_contents($configPath), true);

    $data = [
        "start" => $config['registration']['period']['start'],
        "end" => $config['registration']['period']['end'],
    ];
    return $data;
}


