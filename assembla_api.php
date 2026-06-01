<?php

session_start();

header('Content-Type: application/json');

echo json_encode([
    'session' => session_id(),
    'token' => $_SESSION['access_token'] ?? 'NO TOKEN'
]);
exit;

/* =========================================
   VALIDAR TOKEN
========================================= */



if(!isset($_SESSION['access_token'])){

    echo json_encode([
        'error' => 'No existe access token'
    ]);

    exit;
}

$token =
    $_SESSION['access_token'];

/* =========================================
   PARAMETROS
========================================= */

$endpoint =
    $_GET['endpoint'] ?? '';

$spaceId =
    $_GET['space_id'] ?? '';

$page =
    $_GET['page'] ?? 0;

/* =========================================
   URLS
========================================= */

$url = '';

if($endpoint === 'spaces'){

    $url =
        'https://api.assembla.com/v1/spaces.json';
}

elseif($endpoint === 'tickets'){

    $url =
        "https://api.assembla.com/v1/spaces/$spaceId/tickets.json?page=$page";
}

elseif($endpoint === 'milestones'){

    $url =
        "https://api.assembla.com/v1/spaces/$spaceId/milestones.json?page=$page";
}

elseif($endpoint === 'ticket_comments'){
    $ticketId =
    $_GET['ticket_id'] ?? '';

$url =
    "https://api.assembla.com/v1/spaces/$spaceId/tickets/id/$ticketId.json";
    $ticketId =
        $_GET['ticket_id'] ?? '';

    $url =
        "https://api.assembla.com/v1/spaces/$spaceId/tickets/id/$ticketId/ticket_comments.json?page=$page";
}

else{

    echo json_encode([
        'error' => 'Endpoint inválido'
    ]);

    exit;
}

/* =========================================
   CURL
========================================= */

echo json_encode([
    'token' => $token,
    'url' => $url,
    'headers' => [
        "Authorization: Bearer $token"
    ]
]);
exit;

$curl =    curl_init();

curl_setopt_array($curl, [

    CURLOPT_URL => $url,

    CURLOPT_RETURNTRANSFER => true,

    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer $token",
        "Accept: application/json"
    ],

    CURLOPT_TIMEOUT => 30
]);


error_log("TOKEN: " . $token);
error_log("URL: " . $url);


$response =
    curl_exec($curl);

$httpCode =
    curl_getinfo($curl, CURLINFO_HTTP_CODE);

$error =
    curl_error($curl);

curl_close($curl);

/* =========================================
   ERROR CURL
========================================= */

if($error){

    echo json_encode([
        'error' => $error
    ]);

    exit;
}

/* =========================================
   ERROR HTTP
========================================= */

if($httpCode >= 400){

    echo json_encode([
        'error' => 'Error HTTP',
        'status' => $httpCode,
        'response' => $response
    ]);

    exit;
}

/* =========================================
   VALIDAR JSON
========================================= */

if(empty($response)){

    echo json_encode([]);
    exit;
}

$json =
    json_decode($response, true);

/* =========================================
   JSON INVALIDO
========================================= */

if(json_last_error() !== JSON_ERROR_NONE){

    echo json_encode([
        'error' => 'JSON inválido',
        'detalle' => json_last_error_msg(),
        'raw' => $response
    ]);

    exit;
}



/* =========================================
   RESPUESTA FINAL
========================================= */

echo json_encode($json);