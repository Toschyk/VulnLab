<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru"><head><meta charset="utf-8">
<title>VulnLab — вход</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
</head><body>
<main class="container" style="max-width:480px;padding-top:3rem">
  <div class="hero">
    <h1>VulnLab</h1>
    <p>Учебная платформа для практики веб-безопасности</p>
  </div>
  <div class="card">
    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger">Неверный логин или пароль</div>
    <?php endif; ?>
    <form method="post" action="auth.php">
      <div class="form-group">
        <label>Логин</label>
        <input class="form-control" name="username" autofocus required>
      </div>
      <div class="form-group">
        <label>Пароль</label>
        <input class="form-control" name="password" type="password" required>
      </div>
      <button class="btn btn-primary" style="width:100%">Войти</button>
    </form>
    <p class="muted center mt-2 mb-0">
      <a href="password_reset.php">Забыли пароль?</a>
    </p>
    <p class="muted center mt-2 mb-0">
         Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
    </p>
  </div>
  <div class="alert alert-warning">⚠ Сайт намеренно уязвим. Не публикуйте его в интернет.</div>
</main>
</body></html>