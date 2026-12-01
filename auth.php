<?php
require 'config.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// VULNERABLE: SQL-инъекция через конкатенацию
$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password' LIMIT 1";
$res = $mysqli->query($sql);
// VULNERABLE: логируем каждую попытку, но без rate limit / lockout / captcha
$logUser = $mysqli->real_escape_string($username);
$logIp   = $mysqli->real_escape_string($_SERVER['REMOTE_ADDR'] ?? '');
$ok      = ($res && $res->num_rows > 0) ? 1 : 0;
$mysqli->query("INSERT INTO login_history (username, ip, success) VALUES ('$logUser', '$logIp', $ok)");
$mysqli->query("INSERT INTO audit_log (user_id, action, ip, details) VALUES (
    " . ($ok ? (int)$user['id'] : "NULL") . ",
    '" . ($ok ? 'login' : 'login_failed') . "',
    '{$logIp}',
    'username=" . $logUser . "'
)");
if ($res && $res->num_rows > 0) {
    $user = $res->fetch_assoc();
    $_SESSION['user_id']  = (int)$user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $user['role'];
    header('Location: dashboard.php');
    exit;
}
header('Location: index.php?error=1');