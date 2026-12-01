<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
include 'header.php';
?>
<h1>DOM-based XSS</h1>
<p class="muted">Параметр <code>#hash</code> читается из адресной строки и вставляется через <code>innerHTML</code>.</p>

<div class="card">
  <p style="margin:0 0 .5rem 0">Введите что-нибудь после <code>#</code>:</p>
  <div id="output" style="font-size:1.1rem"></div>
</div>

<script>
  // VULNERABLE: DOM-based XSS — location.hash → innerHTML, без sanitize
  document.getElementById('output').innerHTML = decodeURIComponent(location.hash.slice(1));
</script>
<?php include 'footer.php'; ?>