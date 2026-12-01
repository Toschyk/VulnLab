<?php
// VULNERABLE: подгружает и отдаёт JS с произвольного URL.
// Атакующий подсовывает свой скрипт — он исполняется в контексте вашего сайта.
$src = $_GET['src'] ?? '';
if ($src === '') { http_response_code(400); exit('missing src'); }

header('Content-Type: application/javascript');
echo @file_get_contents($src);