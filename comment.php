<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = $_POST['content'] ?? '';
    $uid = (int)$_SESSION['user_id'];
    // VULNERABLE: SQLi в INSERT
    $mysqli->query("INSERT INTO comments (user_id, content) VALUES ($uid, '$content')");
}

include 'header.php';
?>
<h1>Комментарии</h1>

<div class="card">
  <form method="post">
    <div class="form-group">
      <label>Ваш комментарий</label>
      <textarea class="form-control" name="content" placeholder="Поделитесь мыслями..." required></textarea>
    </div>
    <button class="btn btn-primary">Отправить</button>
  </form>
</div>

<h2>Лента</h2>
<?php
$res = $mysqli->query("SELECT c.*, u.username FROM comments c LEFT JOIN users u ON u.id = c.user_id ORDER BY c.id DESC");
while ($row = $res->fetch_assoc()):
?>
  <div class="comment">
    <div class="comment-meta"><b><?= $row['username'] ?? 'unknown' ?></b> · <?= $row['created_at'] ?></div>
    <!-- VULNERABLE: Stored XSS -->
    <?= $row['content'] ?>
  </div>
<?php endwhile; ?>
<?php include 'footer.php'; ?>