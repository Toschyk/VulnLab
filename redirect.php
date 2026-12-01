<?php
// VULNERABLE: Open Redirect — редирект на любой URL без whitelist
$to = $_GET['to'] ?? 'dashboard.php';
header('Location: ' . $to);
exit;