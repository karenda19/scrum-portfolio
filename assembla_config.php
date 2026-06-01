
<?php

session_start();

/* =========================================
CONFIG OAUTH
========================================= */

define(
    'ASSEMBLA_CLIENT_ID',
    'TU_CLIENT_ID'
);

define(
    'ASSEMBLA_CLIENT_SECRET',
    'TU_CLIENT_SECRET'
);

define(
    'ASSEMBLA_REDIRECT_URI',
    'http://localhost/Proyecto%20Gestion/assembla_callback.php'
);

/* =========================================
API URL
========================================= */

define(
    'ASSEMBLA_API',
    'https://api.assembla.com/v1/'
);

