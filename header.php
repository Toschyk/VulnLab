<?php
// Класс темы/языка, который хранится в cookie
class Prefs {
    public $theme = 'dark';
    public $lang  = 'ru';
    public $welcomeText = '';
    public $sourceFile = '';
    public function __wakeup() {
        // VULNERABLE: Insecure Deserialization — читает любой файл по пути из cookie
        if ($this->sourceFile !== '') {
            $this->welcomeText = (string)@file_get_contents($this->sourceFile);
        }
    }
}
$prefs = new Prefs();
if (isset($_COOKIE['prefs'])) {
    // VULNERABLE: unserialize на cookie без allowed_classes
    $obj = @unserialize(base64_decode($_COOKIE['prefs']));
    if ($obj instanceof Prefs) { $prefs = $obj; }
}
?>
<!DOCTYPE html>
<html lang="ru"><head><meta charset="utf-8">
<title>VulnLab</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<link rel="icon" type="image/svg+xml" href="favicon.svg">
<link rel="mask-icon" href="favicon.svg" color="#06b6d4">
<meta name="theme-color" content="#0f172a">
<!-- VULNERABLE: jQuery 1.12.4 — известные CVE-2019-11358, CVE-2020-11022/11023 -->
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
</head><body>
<nav class="nav">
  <div class="nav-inner">
    <a href="<?= !empty($_SESSION['user_id']) ? 'dashboard.php' : 'index.php' ?>" class="logo">VulnLab</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
    <div class="nav-links">
      <a href="dashboard.php">Кабинет</a>

      <div class="nav-group">
        <a href="#" onclick="return false">Атаки ▾</a>
        <div class="nav-dropdown">
          <a href="search.php">Поиск (XSS)</a>
          <a href="comments.php">Комментарии</a>
          <a href="upload.php">Загрузка</a>
          <a href="ping.php">Ping</a>
          <a href="fetch.php">SSRF</a>
          <a href="view.php">LFI</a>
          <a href="import.php">XXE</a>
          <a href="dom.php">DOM XSS</a>
          <a href="redirect.php">Open Redirect</a>
          <a href="shop.php">Магазин</a>
          <a href="notify.php">Blind XSS</a>
        </div>
      </div>

      <div class="nav-group">
        <a href="#" onclick="return false">DoS ▾</a>
        <div class="nav-dropdown">
          <a href="heavy.php">Нагрузка</a>
          <a href="db_slow.php">DB connections</a>
          <a href="amplify.php">Amplify</a>
        </div>
      </div>

      <a href="challenges.php">Задания</a>
      <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="solutions.php">Решения</a>
        <a href="admin.php">Админ</a>
      <?php endif; ?>
      <a href="logout.php" class="btn btn-ghost" style="padding:0.35rem 0.75rem">Выход</a>
    </div>
    <?php endif; ?>
  </div>
</nav>
<main class="container">