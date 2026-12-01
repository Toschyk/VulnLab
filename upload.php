<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }

if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }

$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    // VULNERABLE: нет проверки расширения/типа
    $name = basename($_FILES['file']['name']);
    $dest = 'uploads/' . $name;
    if (move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
        $uid = (int)$_SESSION['user_id'];
        $safe = $mysqli->real_escape_string($name);
        $mysqli->query("INSERT INTO files (user_id, filename, original_name) VALUES ($uid, '$safe', '$safe')");
        $message = "Файл <a href=\"$dest\">$name</a> загружен";
    }
}

include 'header.php';
?>
<h1>Файлы</h1>

<?php if ($message): ?>
<div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<div class="card">
  <form method="post" enctype="multipart/form-data">
    <div class="form-group">
      <label>Выберите файл</label>
      <input class="form-control" type="file" name="file" required>
    </div>
    <button class="btn btn-primary">Загрузить</button>
  </form>
</div>

<h2>Загруженные файлы</h2>
<div class="card card-table">
  <table class="table">
    <tr><th>Файл</th><th>Загружен</th></tr>
    <?php $res = $mysqli->query("SELECT * FROM files ORDER BY id DESC"); while ($f = $res->fetch_assoc()): ?>
    <tr>
      <td><a href="uploads/<?= $f['filename'] ?>"><?= $f['original_name'] ?></a></td>
      <td class="muted"><?= $f['uploaded_at'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include 'footer.php'; ?>