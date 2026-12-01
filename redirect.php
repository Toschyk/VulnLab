<?php
$to = $_GET['to'] ?? 'dashboard.php';
header('Location: ' . $to);
exit;