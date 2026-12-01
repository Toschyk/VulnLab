<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // в OSPanel по умолчанию пусто
define('DB_NAME', 'vulnlab');

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    die('DB error: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');