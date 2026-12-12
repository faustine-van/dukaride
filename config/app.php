<?php
define('APP_NAME', 'DukaRide');
define('BASE_URL', '/duka-ride');
// define('BASE_URL', '');
define('CURRENCY', 'RWF');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
