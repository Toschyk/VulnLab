<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$mode = $_GET['mode'] ?? '';
include 'header.php';
?>
<h1>Тяжёлые вычисления</h1>
<p class="muted">Эндпоинт без rate limit. Откройте несколько вкладок одновременно — Apache упрётся в MaxRequestWorkers.</p>

<div class="card">
  <div class="flex" style="flex-wrap:wrap;gap:.5rem">
    <a class="btn btn-primary" href="?mode=sleep">sleep 5</a>
    <a class="btn btn-ghost" href="?mode=cpu">CPU</a>
    <a class="btn btn-ghost" href="?mode=hash">bcrypt</a>
    <a class="btn btn-ghost" href="?mode=memory">Memory bomb</a>
    <a class="btn btn-ghost" href="?mode=redos">ReDoS</a>
    <a class="btn btn-ghost" href="?mode=slow">Slow 60s</a>
    <a class="btn btn-ghost" href="?mode=db_sleep">DB SLEEP</a>
  </div>
</div>

<?php if ($mode === 'sleep'): ?>
  <?php sleep(5); ?>
  <div class="alert alert-success">sleep(5) завершён</div>

<?php elseif ($mode === 'cpu'): ?>
  <?php $n = 0; for ($i = 0; $i < 20000000; $i++) { $n += $i; } ?>
  <div class="alert alert-success">Сумма 20M итераций: <?= $n ?></div>

<?php elseif ($mode === 'hash'): ?>
  <?php $h = password_hash('x', PASSWORD_BCRYPT, ['cost' => 14]); ?>
  <div class="alert alert-success">bcrypt cost=14: <code><?= substr($h, 0, 40) ?>…</code></div>

<?php elseif ($mode === 'memory'): ?>
  <?php
    set_time_limit(120);
    ini_set('memory_limit', '512M');
    $blob = [];
    $total = 0;
    for ($i = 0; $i < 400000; $i++) {
        $blob[] = str_repeat('A', 1024);
        $total += 1024;
    }
  ?>
  <div class="alert alert-success">Выделено: ~<?= round($total / 1048576) ?> МБ</div>

<?php elseif ($mode === 'redos'): ?>
  <?php
    set_time_limit(120);
    $start = microtime(true);
    $payload = str_repeat('a', 30) . '!';  
    preg_match('/^(a+)+$/', $payload);
    $elapsed = round(microtime(true) - $start, 3);
  ?>
  <div class="alert <?= $elapsed > 2 ? 'alert-danger' : 'alert-success' ?>">
    Регулярка на 31 символе: <b><?= $elapsed ?> сек</b> CPU.
    <?= $elapsed > 2 ? 'Это ReDoS — поток занят, остальные ждут.' : '' ?>
  </div>

<?php elseif ($mode === 'slow'): ?>
  <?php
    set_time_limit(90);
    sleep(60);
  ?>
  <div class="alert alert-success">sleep(60) завершён</div>

<?php elseif ($mode === 'db_sleep'): ?>
  <?php
    set_time_limit(90);
    $mysqli->query("SELECT SLEEP(60)");
  ?>
  <div class="alert alert-success">MySQL SLEEP(60) завершён</div>

<?php endif; ?>
<?php include 'footer.php'; ?>