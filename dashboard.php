<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
include 'header.php';
?>
<h1>Добро пожаловать, <?= $_SESSION['username'] ?></h1>
<?php if (!empty($prefs->welcomeText)): ?>
<div class="alert alert-success"><?= $prefs->welcomeText ?></div>
<?php endif; ?>
<p class="muted">
  Роль: <span class="badge <?= $_SESSION['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>"><?= $_SESSION['role'] ?></span>
</p>

<div class="grid mt-2">
  <a href="profile.php?id=<?= $_SESSION['user_id'] ?>" class="tile">
    <div class="tile-icon">👤</div>
    <div class="tile-title">Профиль</div>
    <div class="tile-desc">Ваши данные и настройки</div>
  </a>
  <a href="search.php" class="tile">
    <div class="tile-icon">🔍</div>
    <div class="tile-title">Поиск</div>
    <div class="tile-desc">Найти пользователя по запросу</div>
  </a>
  <a href="comments.php" class="tile">
    <div class="tile-icon">💬</div>
    <div class="tile-title">Комментарии</div>
    <div class="tile-desc">Оставить сообщение</div>
  </a>
  <a href="upload.php" class="tile">
    <div class="tile-icon">📁</div>
    <div class="tile-title">Файлы</div>
    <div class="tile-desc">Загрузить документы</div>
  </a>
  <a href="ping.php" class="tile">
    <div class="tile-icon">🌐</div>
    <div class="tile-title">Ping</div>
    <div class="tile-desc">Проверить доступность хоста</div>
  </a>
    <a href="fetch.php" class="tile">
    <div class="tile-icon">🔗</div>
    <div class="tile-title">Импорт по URL</div>
    <div class="tile-desc">Загрузить картинку по ссылке</div>
  </a>
  <a href="view.php" class="tile">
    <div class="tile-icon">📄</div>
    <div class="tile-title">Страницы</div>
    <div class="tile-desc">О проекте, помощь</div>
  </a>
  <a href="import.php" class="tile">
    <div class="tile-icon">📥</div>
    <div class="tile-title">Импорт XML</div>
    <div class="tile-desc">Загрузить данные в XML</div>
  </a>
    <a href="dom.php" class="tile">
    <div class="tile-icon">🧩</div>
    <div class="tile-title">DOM</div>
    <div class="tile-desc">Демонстрация DOM-based XSS</div>
  </a>
  <a href="heavy.php" class="tile">
    <div class="tile-icon">⏳</div>
    <div class="tile-title">Нагрузка</div>
    <div class="tile-desc">Тяжёлые операции без лимита</div>
  </a>
  <a href="about.php" class="tile">
    <div class="tile-icon">📋</div>
    <div class="tile-title">О системе</div>
    <div class="tile-desc">Версии компонентов</div>
  </a>
  <a href="info.php" class="tile">
    <div class="tile-icon">ℹ️</div>
    <div class="tile-title">phpinfo</div>
    <div class="tile-desc">Полная информация о PHP</div>
  </a>
  <a href="db_slow.php" class="tile">
    <div class="tile-icon">🗄️</div>
    <div class="tile-title">DB connections</div>
    <div class="tile-desc">Исчерпание пула MySQL</div>
  </a>
  <a href="amplify.php" class="tile">
    <div class="tile-icon">🔁</div>
    <div class="tile-title">Amplify</div>
    <div class="tile-desc">Самоусиление через cURL</div>
  </a>
  <a href="challenges.php" class="tile">
    <div class="tile-icon">🎯</div>
    <div class="tile-title">Задания</div>
    <div class="tile-desc">Карта уязвимостей</div>
  </a>
  <a href="shop.php" class="tile">
  <div class="tile-icon">🛒</div><div class="tile-title">Магазин</div>
  <div class="tile-desc">Business logic flaw</div>
</a>
<a href="notify.php" class="tile">
  <div class="tile-icon">📨</div><div class="tile-title">Сообщение админу</div>
  <div class="tile-desc">Blind XSS</div>
</a>
<a href="password_reset.php" class="tile">
  <div class="tile-icon">🔑</div><div class="tile-title">Сброс пароля</div>
  <div class="tile-desc">Weak token</div>
</a>
<a href="challenges.php" class="tile">
  <div class="tile-icon">🎯</div><div class="tile-title">Задания</div>
  <div class="tile-desc">Карта уязвимостей</div>
</a>
  <?php if ($_SESSION['role'] === 'admin'): ?>
  <a href="admin.php" class="tile">
    <div class="tile-icon">⚙️</div>
    <div class="tile-title">Админ-панель</div>
    <div class="tile-desc">Управление пользователями</div>
  </a>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>