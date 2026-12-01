<?php
if ($_SERVER['REMOTE_ADDR'] !== '127.0.0.1' && $_SERVER['REMOTE_ADDR'] !== '::1') {
    http_response_code(403); exit('Только с localhost');
}
if (($_POST['password'] ?? '') !== 'RESET_VULNLAB') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') { echo '<p style="color:red">Неверный пароль</p>'; }
    echo '<form method="post"><input type="password" name="password" placeholder="RESET_VULNLAB"><button>Сбросить</button></form>';
    exit;
}

$sql = file_get_contents(__DIR__ . '/install.sql');
$tmp = new mysqli('localhost', 'root', '');
$tmp->multi_query($sql);
do {} while ($tmp->more_results() && $tmp->next_result());
@$tmp->query("USE vulnlab; CREATE TABLE IF NOT EXISTS login_history (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(100), ip VARCHAR(45), success TINYINT(1) DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);");

foreach (glob(__DIR__ . '/uploads/*') as $f) { if (is_file($f)) unlink($f); }

@unlink('C:/hacked.txt');

session_start();
session_destroy();
echo '<p style="color:green">Среда сброшена. <a href="index.php">Войти заново</a></p>';