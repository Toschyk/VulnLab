<?php
// setup.php — выполнить ОДИН РАЗ, потом удалить!
$mysqli = new mysqli('localhost', 'root', '');

$sql = file_get_contents(__DIR__ . '/install.sql');
if (!$mysqli->multi_query($sql)) {
    die('Ошибка установки: ' . $mysqli->error);
}
do {} while ($mysqli->more_results() && $mysqli->next_result());

echo '<p>База vulnlab успешно создана. Перейдите на <a href="index.php">index.php</a>.</p>';
echo '<p style="color:red">УДАЛИТЕ этот файл после установки!</p>';