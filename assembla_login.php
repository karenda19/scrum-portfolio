<?php

session_start();

$client_id = "cRa7DmwSGr8yoLXKd-hb0l";

$redirect_uri =
"http://localhost/Proyecto%20Gestion/assembla_callback.php";

$url =
"https://api.assembla.com/authorization?" .
"http://localhost/Proyecto%20Gestion/assembla_callback.php";

$url =
"https://api.assembla.com/authorization?" .
"client_id=" . urlencode($client_id) .
"&response_type=code" .
"&redirect_uri=" . urlencode($redirect_uri);

header("Location: " . $url);

exit;
?>