<?php
// test_all.php — только с localhost
if ($_SERVER['REMOTE_ADDR'] !== '127.0.0.1') { http_response_code(403); exit; }
$tests = [
    'SQLi login' => fn() => str_contains(file_get_contents('http://localhost:88/auth.php?test'), 'error'),
    'Reflected XSS' => fn() => str_contains(file_get_contents('http://localhost:88/search.php?q=<b>x</b>'), '<b>x</b>'),
    // ... по одному на каждую уязвимость
];
$results = [];
foreach ($tests as $name => $fn) {
    try { $results[$name] = $fn() ? '✅ работает' : '❌ СЛОМАНО'; }
    catch (Throwable $e) { $results[$name] = '⚠️ ошибка: ' . $e->getMessage(); }
}