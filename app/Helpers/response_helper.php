<?php

function api_response($code = 200, $message = '', $data = [])
{
    $response = [
        'code' => $code,
        'message' => $message,
        'data' => $data,
    ];
    return response()->setJSON($response);
}
