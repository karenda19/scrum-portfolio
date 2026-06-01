<?php

session_start();

/* =========================================
   CONFIG
========================================= */

$clientId =
    'cRa7DmwSGr8yoLXKd-hb0l';

$clientSecret =
    '3763cf98312b11f3799d33ce58456cb5';

$redirectUri =
    'http://localhost/Proyecto%20Gestion/assembla_callback.php';

/* =========================================
   VALIDAR CODE
========================================= */

if(!isset($_GET['code'])){

    die('No existe CODE');
}

$code =
    $_GET['code'];

/* =========================================
   TOKEN URL
========================================= */

$url =
    'https://api.assembla.com/token';

/* =========================================
   DATA
========================================= */

$postFields = [

    'grant_type' => 'authorization_code',

    'code' => $code,

    'client_id' => $clientId,

    'client_secret' => $clientSecret,

    'redirect_uri' => $redirectUri
];

/* =========================================
   CURL
========================================= */

$curl =
    curl_init();

curl_setopt_array($curl, [

    CURLOPT_URL => $url,

    CURLOPT_POST => true,

    CURLOPT_POSTFIELDS =>
        http_build_query($postFields),

    CURLOPT_RETURNTRANSFER => true,

    CURLOPT_HTTPHEADER => [
        'Content-Type: application/x-www-form-urlencoded'
    ]
]);

$response =
    curl_exec($curl);

$error =
    curl_error($curl);

curl_close($curl);

/* =========================================
   ERROR CURL
========================================= */

if($error){

    die($error);
}

/* =========================================
   JSON
========================================= */

$data =
    json_decode($response, true);

/* =========================================
   DEBUG
========================================= */

if(isset($data['error'])){

    echo '<pre>';
    print_r($data);
    echo '</pre>';

    exit;
}

/* =========================================
   TOKEN
========================================= */

if(!isset($data['access_token'])){

    echo '<pre>';
    print_r($data);
    echo '</pre>';

    exit;
}

/* =========================================
   SAVE SESSION
========================================= */

$_SESSION['access_token'] =
    $data['access_token'];

/* =========================================
   REDIRECT
========================================= */

header(
    'Location: configuracion.html'
);

exit;