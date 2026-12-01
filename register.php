<?php require 'config.php';
$message = ''; $isError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;
    unset($data['submit']);
    // VULNERABLE: Mass Assignment — все поля из формы идут в INSERT, включая role
    $cols = []; $vals = [];
    foreach ($data as $k => $v) {
        $cols[] = '`' . $mysqli->real_escape_string($k) . '`';
        $vals[] = "'" . $mysqli->real_escape_string($v) . "'";
    }
    $sql = "INSERT INTO users (" . implode(',', $cols) . ") VALUES (" . implode(',', $vals) . ")";
    try {
        $mysqli->query($sql);
        $message = 'Аккаунт создан. <a href="index.php">Войти</a>';
    } catch (mysqli_sql_exception $e) {
        $isError = true;
        $message = $e->getCode() === 1062
            ? 'Логин уже занят. Выберите другой. (SQL: ' . htmlspecialchars($e->getMessage()) . ')'
            : 'Ошибка БД: ' . htmlspecialchars($e->getMessage());
    }
}
include 'header.php';
?>
<div class="hero" style="padding:1.5rem 0">
    <h1>Регистрация</h1>
    <p>Создайте аккаунт в VulnLab</p>
</div>

<div class="card" style="max-width:480px;margin:0 auto">
    <?php if ($message): ?>
        <div class="alert <?= $isError ? 'alert-danger' : 'alert-success' ?>"><?= $message ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="form-group"><label>Логин</label><input class="form-control" name="username" required></div>
        <div class="form-group"><label>Пароль</label><input class="form-control" name="password" type="password" required></div>
        <div class="form-group"><label>Email</label><input class="form-control" name="email" type="email"></div>
        <button class="btn btn-primary" style="width:100%">Создать аккаунт</button>
    </form>
    <p class="muted center mt-2 mb-0"><a href="index.php">Уже есть аккаунт? Войти</a></p>
</div>
<?php include 'footer.php'; ?>