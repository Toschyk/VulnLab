<?php require 'config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $res = $mysqli->query("SELECT id FROM users WHERE username = '{$mysqli->real_escape_string($username)}'");
    if ($u = $res->fetch_assoc()) {
        // VULNERABLE: предсказуемый токен (md5 от id+time)
        $token = md5($u['id'] . time());
        $mysqli->query("INSERT INTO password_resets (user_id, token, expires_at)
                        VALUES ({$u['id']}, '$token', NOW() + INTERVAL 1 DAY)");
        $message = "Ссылка для сброса: <a href=\"password_reset.php?token=$token\">password_reset.php?token=$token</a>";
    } else {
        $message = 'Пользователь не найден';
    }
}
include 'header.php';
?>
<h1>Сброс пароля</h1>
<div class="card">
    <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
    <form method="post">
        <div class="form-group"><label>Логин</label><input class="form-control" name="username" required></div>
        <button class="btn btn-primary">Сбросить</button>
    </form>
</div>
<?php if (isset($_GET['token'])): ?>
    <?php
    // VULNERABLE: токен не одноразовый, не проверяется на used, можно переиспользовать
    $t = $_GET['token'];
    $r = $mysqli->query("SELECT * FROM password_resets WHERE token = '{$mysqli->real_escape_string($t)}'");
    if ($row = $r->fetch_assoc()):
    ?>
    <div class="card">
        <p>Токен валиден для пользователя #<?= $row['user_id'] ?></p>
        <form method="post" action="password_reset_confirm.php">
            <input type="hidden" name="token" value="<?= htmlspecialchars($t) ?>">
            <div class="form-group"><label>Новый пароль</label><input class="form-control" name="password" type="password" required></div>
            <button class="btn btn-primary">Сменить</button>
        </form>
    </div>
    <?php endif; ?>
<?php endif; ?>
<?php include 'footer.php'; ?>