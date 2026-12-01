<?php
$src = $_GET['src'] ?? '';
if ($src === '') { http_response_code(400); exit('missing src'); }

header('Content-Type: application/javascript');
echo @file_get_contents($src);