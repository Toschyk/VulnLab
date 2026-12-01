<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = $_POST['message'] ?? '';
    // VULNERABLE: не экранируется, попадёт в admin.php и сработает у админа
    $mysqli->query("INSERT INTO notifications (user_id, content) VALUES ({$_SESSION['user_id']}, '{$mysqli->real_escape_string($msg)}')");
    $ok = 'Сообщение отправлено администратору';
}
include 'header.php';
?>
<h1>Сообщение администратору</h1>
<?php if (isset($ok)): ?><div class="alert alert-success"><?= $ok ?></div><?php endif; ?>
<div class="card">
    <form method="post">
        <div class="form-group"><label>Текст</label><textarea class="form-control" name="message"></textarea></div>
        <button class="btn btn-primary">Отправить</button>
    </form>
</div>
<?php include 'footer.php'; ?>