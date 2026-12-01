<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
include 'header.php';
$host = $_GET['host'] ?? '';
?>
<h1>Ping-утилита</h1>

<div class="card">
  <form method="get" class="flex">
    <input class="form-control" name="host" value="<?= htmlspecialchars($host) ?>" placeholder="example.com или 127.0.0.1">
    <button class="btn btn-primary">Ping</button>
  </form>
</div>

<?php if ($host !== ''): ?>
<div class="card">
  <h2 style="margin-top:0">Результат</h2>
  <!-- VULNERABLE: command injection -->
  <pre class="output"><?php system("ping -n 2 " . $host); ?></pre>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>