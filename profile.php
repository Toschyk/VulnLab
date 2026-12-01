<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
// VULNERABLE: CSRF — смена email без токена
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $newEmail = $mysqli->real_escape_string($_POST['email']);
    $uid = (int)$_SESSION['user_id'];
    $mysqli->query("UPDATE users SET email = '$newEmail' WHERE id = $uid");
    $msg = 'Email обновлён';
}
$id = (int)($_GET['id'] ?? 0);
// VULNERABLE: IDOR
$res = $mysqli->query("SELECT * FROM users WHERE id = $id");
$user = $res ? $res->fetch_assoc() : null;
include 'header.php';
?>
<h1>Профиль пользователя</h1>

<?php if ($user): ?>
<div class="card">
  <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem">
    <div style="width:60px;height:60px;border-radius:50%;flex-shrink:0;
                background:linear-gradient(135deg,#06b6d4,#a855f7);
                display:flex;align-items:center;justify-content:center;
                font-size:1.5rem;font-weight:700">
      <?= strtoupper(substr($user['username'], 0, 1)) ?>
    </div>
    <div>
      <h2 style="margin:0"><?= $user['username'] ?></h2>
      <span class="badge <?= $user['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>"><?= $user['role'] ?></span>
    </div>
  </div>
  <table class="table">
    <tr><th>ID</th><td><?= $user['id'] ?></td></tr>
    <tr><th>Email</th><td><?= $user['email'] ?></td></tr>
    <tr><th>О себе</th><td><?= $user['bio'] ?></td></tr>
    <tr><th>Пароль (в открытом виде)</th><td><code><?= $user['password'] ?></code></td></tr>
    <tr><th>Зарегистрирован</th><td><?= $user['created_at'] ?></td></tr>
  </table>
</div>
<?php else: ?>
<div class="alert alert-danger">Пользователь не найден</div>
<?php endif; ?>
<?php if ($id === (int)$_SESSION['user_id']): ?>
<?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
<div class="card">
  <h2 style="margin-top:0">Изменить email</h2>
  <form method="post">
    <div class="form-group">
      <label>Новый email</label>
      <input class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>">
    </div>
    <button class="btn btn-primary">Сохранить</button>
  </form>
</div>
<div class="card">
  <h2 style="margin-top:0">API-ключи</h2>
  <?php $keys = $mysqli->query("SELECT * FROM api_keys WHERE user_id=$id");
  if ($keys->num_rows === 0): ?>
    <p class="muted">Ключей нет.</p>
  <?php else: ?>
    <table class="table">
      <tr><th>Ключ</th><th>Scope</th><th>Создан</th></tr>
      <?php while ($k = $keys->fetch_assoc()): ?>
      <tr><td><code><?= $k['key_value'] ?></code></td>
          <td><?= $k['scope'] ?></td>
          <td class="muted"><?= $k['created_at'] ?></td></tr>
      <?php endwhile; ?>
    </table>
  <?php endif; ?>
  <p class="mt-2"><a href="password_reset.php">Сбросить пароль</a></p>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>