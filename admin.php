<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
// VULNERABLE: нет проверки роли — любой авторизованный попадает в админку
include 'header.php';

// Утилита: безопасный запрос — возвращает массив строк или []
function safe_rows(mysqli $db, string $sql): array {
    $res = $db->query($sql);
    if ($res === false) return [];
    $out = [];
    while ($row = $res->fetch_assoc()) { $out[] = $row; }
    return $out;
}

function table_exists(mysqli $db, string $name): bool {
    $res = $db->query("SHOW TABLES LIKE '" . $db->real_escape_string($name) . "'");
    return $res !== false && $res->num_rows > 0;
}
?>

<h1>Админ-панель</h1>
<p class="muted">Список всех пользователей системы.</p>

<!-- ---------- Пользователи ---------- -->
<?php $users = safe_rows($mysqli, "SELECT id, username, email, role, password FROM users ORDER BY id"); ?>
<h2>Пользователи</h2>
<div class="card card-table">
  <table class="table">
    <tr><th>ID</th><th>Логин</th><th>Email</th><th>Роль</th><th>Пароль</th></tr>
    <?php if (empty($users)): ?>
      <tr><td colspan="5" class="muted">Нет данных</td></tr>
    <?php else: foreach ($users as $u): ?>
      <tr>
        <td><?= (int)$u['id'] ?></td>
        <td><?= htmlspecialchars($u['username'] ?? '') ?></td>
        <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
        <td><span class="badge <?= ($u['role'] ?? '') === 'admin' ? 'badge-admin' : 'badge-user' ?>"><?= htmlspecialchars($u['role'] ?? '') ?></span></td>
        <td><code><?= htmlspecialchars($u['password'] ?? '') ?></code></td>
      </tr>
    <?php endforeach; endif; ?>
  </table>
</div>

<!-- ---------- Попытки входа ---------- -->
<h2>Попытки входа</h2>
<?php if (table_exists($mysqli, 'login_history')): ?>
  <?php $log = safe_rows($mysqli, "SELECT * FROM login_history ORDER BY id DESC LIMIT 100"); ?>
  <div class="card card-table">
    <table class="table">
      <tr><th>Время</th><th>Логин</th><th>IP</th><th>Успех</th></tr>
      <?php if (empty($log)): ?>
        <tr><td colspan="4" class="muted">Пока никто не входил</td></tr>
      <?php else: foreach ($log as $r): ?>
        <tr>
          <td class="muted"><?= htmlspecialchars($r['created_at'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['username'] ?? '') ?></td>
          <td class="muted"><?= htmlspecialchars($r['ip'] ?? '') ?></td>
          <td><?= !empty($r['success']) ? '<span class="badge badge-user">да</span>' : '<span class="badge badge-admin">нет</span>' ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </table>
  </div>
<?php else: ?>
  <div class="alert alert-warning">Таблица <code>login_history</code> не создана — выполните миграцию.</div>
<?php endif; ?>

<!-- ---------- Сообщения (Blind XSS) ---------- -->
<h2>Сообщения пользователей (Blind XSS)</h2>
<?php if (table_exists($mysqli, 'notifications')): ?>
  <?php
  // VULNERABLE: content выводится без htmlspecialchars — payload сработает у админа.
  $notes = safe_rows($mysqli, "SELECT n.*, u.username FROM notifications n LEFT JOIN users u ON u.id=n.user_id ORDER BY n.id DESC LIMIT 50");
  ?>
  <div class="card card-table">
    <table class="table">
      <tr><th>ID</th><th>Пользователь</th><th>Текст</th><th>Дата</th></tr>
      <?php if (empty($notes)): ?>
        <tr><td colspan="4" class="muted">Пока сообщений нет</td></tr>
      <?php else: foreach ($notes as $r): ?>
        <tr>
          <td><?= (int)($r['id'] ?? 0) ?></td>
          <td><?= htmlspecialchars($r['username'] ?? '?') ?></td>
          <td><?= $r['content'] /* ← НАМЕРЕННО без экранирования */ ?></td>
          <td class="muted"><?= htmlspecialchars($r['created_at'] ?? '') ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </table>
  </div>
<?php else: ?>
  <div class="alert alert-warning">Таблица <code>notifications</code> не создана.</div>
<?php endif; ?>

<!-- ---------- Активные токены ---------- -->
<h2>Активные токены сброса</h2>
<?php if (table_exists($mysqli, 'password_resets')): ?>
  <?php $tokens = safe_rows($mysqli, "SELECT * FROM password_resets WHERE used=0 ORDER BY id DESC"); ?>
  <div class="card card-table">
    <table class="table">
      <tr><th>ID</th><th>User</th><th>Token</th><th>Expires</th></tr>
      <?php if (empty($tokens)): ?>
        <tr><td colspan="4" class="muted">Активных токенов нет</td></tr>
      <?php else: foreach ($tokens as $r): ?>
        <tr>
          <td><?= (int)($r['id'] ?? 0) ?></td>
          <td><?= (int)($r['user_id'] ?? 0) ?></td>
          <td><code><?= htmlspecialchars($r['token'] ?? '') ?></code></td>
          <td class="muted"><?= htmlspecialchars($r['expires_at'] ?? '') ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </table>
  </div>
<?php else: ?>
  <div class="alert alert-warning">Таблица <code>password_resets</code> не создана.</div>
<?php endif; ?>

<!-- ---------- Audit log ---------- -->
<h2>Audit log</h2>
<?php if (table_exists($mysqli, 'audit_log')): ?>
  <?php $audit = safe_rows($mysqli, "SELECT * FROM audit_log ORDER BY id DESC LIMIT 50"); ?>
  <div class="card card-table">
    <table class="table">
      <tr><th>Время</th><th>User</th><th>Action</th><th>Entity</th><th>Details</th></tr>
      <?php if (empty($audit)): ?>
        <tr><td colspan="5" class="muted">Лог пуст</td></tr>
      <?php else: foreach ($audit as $r): ?>
        <tr>
          <td class="muted"><?= htmlspecialchars($r['created_at'] ?? '') ?></td>
          <td><?= (int)($r['user_id'] ?? 0) ?></td>
          <td><?= htmlspecialchars($r['action'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['entity'] ?? '') ?>#<?= (int)($r['entity_id'] ?? 0) ?></td>
          <td><code><?= htmlspecialchars($r['details'] ?? '') ?></code></td>
        </tr>
      <?php endforeach; endif; ?>
    </table>
  </div>
<?php else: ?>
  <div class="alert alert-warning">Таблица <code>audit_log</code> не создана.</div>
<?php endif; ?>

<?php include 'footer.php'; ?>