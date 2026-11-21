<?php

declare(strict_types=1);
define('APP', __DIR__);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
$config = require APP . '/config.php';
require APP . '/Database.php';
require APP . '/helpers.php';
require APP . '/Model.php';
foreach (glob(APP . '/models/*.php') as $f) require $f;
foreach (glob(APP . '/controllers/*.php') as $f) require $f;
