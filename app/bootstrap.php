<?php

define('BASE_PATH', dirname(__DIR__));

$config = require BASE_PATH . '/app/config.php';

date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Tehran');
mb_internal_encoding('UTF-8');

if ($config['app']['debug']) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

require BASE_PATH . '/app/functions.php';
require BASE_PATH . '/app/database.php';
require BASE_PATH . '/app/auth.php';

if (isset($_GET['lang']) && in_array($_GET['lang'], ['fa', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
