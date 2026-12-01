<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['xml'])) {
    libxml_use_internal_errors(true);
    // VULNERABLE: XXE — LIBXML_NOENT разворачивает внешние сущности, DTDLOAD грузит DTD
    $doc = simplexml_load_string($_POST['xml'], 'SimpleXMLElement', LIBXML_NOENT | LIBXML_DTDLOAD);
    $result = ($doc === false) ? 'Ошибка разбора XML' : $doc->asXML();
}
include 'header.php';
?>
<h1>Импорт XML</h1>
<div class="card">
  <p class="muted" style="margin-top:0">Вставьте XML-документ для импорта.</p>
  <form method="post">
    <div class="form-group">
      <label>XML-данные</label>
      <textarea class="form-control" name="xml" rows="8" placeholder="&lt;data&gt;...&lt;/data&gt;"></textarea>
    </div>
    <button class="btn btn-primary">Импортировать</button>
  </form>
</div>
<?php if ($result !== ''): ?>
<div class="card">
  <h2 style="margin-top:0">Результат</h2>
  <pre class="output"><?= htmlspecialchars($result) ?></pre>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>