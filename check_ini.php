<?php
$checks = [
    'display_errors',          'On',
    'expose_php',              'On',
    'allow_url_fopen',         'On',
    'disable_functions',       '',
    'session.cookie_httponly', 'Off',
    'session.use_strict_mode', 'Off',
    'memory_limit',            '512M',
    'max_execution_time',      '120',
    'upload_max_filesize',     '10M',
    'post_max_size',           '12M',
];
echo '<table border="1" cellpadding="6" style="font-family:monospace">';
echo '<tr><th>Параметр</th><th>Сейчас</th><th>Ожидается</th><th>OK</th></tr>';
foreach ($checks as [$name, $expected]) {
    $current = ini_get($name);
    $ok = ($current === $expected) || ($expected === '' && $current === '');
    echo "<tr><td>$name</td><td>" . htmlspecialchars($current) .
         "</td><td>" . htmlspecialchars($expected) .
         "</td><td style='color:" . ($ok ? 'green' : 'red') . "'>" .
         ($ok ? '✓' : '✗') . "</td></tr>";
}
echo '</table>';