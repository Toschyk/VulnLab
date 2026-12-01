<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$url = $_GET['url'] ?? '';
$content = null; $error = '';
if ($url !== '') {
    // VULNERABLE: SSRF — нет проверки схемы (file://, http://) и адреса
    $content = @file_get_contents($url);
    if ($content === false) { $error = 'Не удалось загрузить'; }
}
include 'header.php';
?>
<h1>Импорт по URL</h1>
<div class="card">
  <p class="muted" style="margin-top:0">Загрузите аватар или картинку по прямой ссылке.</p>
  <form method="get" class="flex">
    <input class="form-control" name="url" value="<?= htmlspecialchars($url) ?>" placeholder="https://example.com/avatar.png">
    <button class="btn btn-primary">Загрузить</button>
  </form>
</div>
<?php if ($error): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php elseif ($content !== null): ?>
  <div class="card">
    <h2 style="margin-top:0">Содержимое (первые 5000 байт)</h2>
    <pre class="output"><?= htmlspecialchars(substr($content, 0, 5000)) ?></pre>
  </div>
<?php endif; ?>
<?php include 'footer.php'; ?>