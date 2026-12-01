<?php
header('Content-Type: application/json');
require 'config.php';

$key = $_GET['key'] ?? '';
$res = $mysqli->query("SELECT * FROM api_keys WHERE key_value = '{$mysqli->real_escape_string($key)}'");
$row = $res->fetch_assoc();
if (!$row) { http_response_code(401); echo json_encode(['error' => 'invalid key']); exit; }

if ($row['scope'] === 'admin') {
    $u = $mysqli->query("SELECT id, username, email, role, password FROM users");
} else {
    $u = $mysqli->query("SELECT id, username, email FROM users");
}
$out = []; while ($r = $u->fetch_assoc()) $out[] = $r;
echo json_encode($out, JSON_UNESCAPED_UNICODE);