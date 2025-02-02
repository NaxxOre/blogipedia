<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define("ROOT_URL", "http://localhost/PHP-MySQL-Blog-Website-with-Admin-Panel/");
define('DB_HOST', 'localhost');
define('DB_USER', 'ato1234');
define('DB_PASS', 'ato1234');
define('DB_NAME', 'blog');
?>
