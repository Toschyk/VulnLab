<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
include 'header.php';
?>
<h1>Исчерпание соединений MySQL</h1>
<p class="muted">Открывает N новых соединений и держит их, пока скрипт работает (60 сек).</p>

<div class="card">
  <form method="get" class="flex">
    <input class="form-control" name="n" type="number" value="50" min="1" max="200">
    <button class="btn btn-primary">Открыть</button>
  </form>
  <p class="muted" style="margin:.75rem 0 0 0">
    Максимум в MySQL 8.0: <code>max_connections = 151</code>.
    Откройте N=200 — новые подключения получат «Too many connections».
  </p>
</div>

<?php if (isset($_GET['n'])): ?>
  <?php
    $n = max(1, min(200, (int)$_GET['n']));
    // VULNERABLE: ни пула, ни ограничителя, ни keepalive — просто новые соединения
    ini_set('max_execution_time', 90);
    $conns = [];
    $ok = 0; $fail = 0;
    for ($i = 0; $i < $n; $i++) {
        $c = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($c->connect_errno) { $fail++; continue; }
        $conns[] = $c;
        $ok++;
    }
    sleep(60); // держим соединения
  ?>
  <div class="alert <?= $fail > 0 ? 'alert-danger' : 'alert-success' ?>">
    Открыто: <b><?= $ok ?></b>, отказано: <b><?= $fail ?></b>.
    <?php if ($fail > 0): ?>MySQL исчерпал пул — phpMyAdmin тоже не подключится!<?php endif; ?>
  </div>
<?php endif; ?>
<?php include 'footer.php'; ?>