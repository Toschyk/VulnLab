<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$done = $_SESSION['challenges_done'] ?? [];
if (isset($_POST['mark'])) {
    $done[(int)$_POST['mark']] = true;
    $_SESSION['challenges_done'] = $done;
}
$challenges = [
    1  => ['SQLi login',  'auth.php',         "admin' -- "],
    2  => ['XSS reflected','search.php?q=',    '<script>alert(1)</script>'],
    3  => ['XSS stored',  'comments.php',      '<img src=x onerror=alert(1)>'],
    4 => ['Weak password reset token', 'password_reset.php', 'token=md5(id+time), перебрать'],
    5 => ['Business logic (qty=-1)',    'shop.php',            'qty=-5 → баланс растёт'],
    6 => ['Blind XSS',                  'notify.php',          '<script>new Image().src=...'],
    7 => ['CSV/formula injection',      'export_csv.php',      'name=="=cmd|...!A1"'],
    8 => ['API key leak',               'api.php?key=',        'sk_admin_... из backup.sql'],
    9 => ['Session fixation',           'fixation.php',        'PHPSESSID не меняется после login'],
    10 => ['Clickjacking',               'clickjack.php',       '<iframe src=...>'],
];
include 'header.php';
?>
<h1>Карта уязвимостей</h1>
<p>Пройдено: <b><?= count($done) ?></b> из <?= count($challenges) ?></p>
<?php foreach ($challenges as $id => $c): ?>
  <div class="card" style="border-left:4px solid <?= isset($done[$id]) ? 'var(--success)' : 'var(--border)' ?>">
    <b>#<?= $id ?> — <?= $c[0] ?></b>
    <div class="muted" style="font-size:.85em">Файл: <code><?= $c[1] ?></code></div>
    <details><summary>Хинт</summary><code><?= htmlspecialchars($c[2]) ?></code></details>
    <?php if (!isset($done[$id])): ?>
      <form method="post" style="display:inline"><input type="hidden" name="mark" value="<?= $id ?>"><button class="btn btn-ghost">Отметить пройденным</button></form>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
<?php include 'footer.php'; ?>