<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$page = $_GET['page'] ?? 'pages/about.php';
include 'header.php';
?>
<h1>Страницы</h1>
<div class="card">
  <p class="muted" style="margin-top:0">Параметр <code>?page=</code> определяет, какую страницу показать.</p>
  <ul style="margin:0">
    <li><a href="view.php?page=pages/about.php">О проекте</a></li>
    <li><a href="view.php?page=pages/help.php">Помощь</a></li>
  </ul>
</div>
<div class="card">
  <?php include $page; /* VULNERABLE: LFI — include без whitelist */ ?>
</div>
<?php include 'footer.php'; ?>