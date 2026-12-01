<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
include 'header.php';
$q = $_GET['q'] ?? '';
?>
<h1>Поиск пользователей</h1>

<div class="card">
  <form method="get" class="flex">
    <input class="form-control" name="q" value="<?= $q ?>" placeholder="Введите имя или email...">
    <button class="btn btn-primary">Искать</button>
  </form>
</div>

<?php if ($q !== ''): ?>
<div class="card">
  <p class="muted" style="margin-top:0">Результаты для запроса:</p>
  <!-- VULNERABLE: Reflected XSS — вывод без экранирования -->
  <p style="font-size:1.1rem;margin-bottom:0"><?= $q ?></p>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>