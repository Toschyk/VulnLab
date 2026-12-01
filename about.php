<?php require 'config.php';
include 'header.php';
?>
<h1>О системе</h1>
<p class="muted">Технический стек и версии компонентов.</p>

<div class="card card-table">
  <table class="table">
    <tr><th>Компонент</th><th>Версия</th><th>Известные CVE</th></tr>
    <tr><td>PHP</td><td><code><?= PHP_VERSION ?></code></td>
        <td><code>CVE-2022-37454</code>, <code>CVE-2022-31625</code> (в версиях 8.1.0–8.1.11)</td></tr>
    <tr><td>jQuery</td><td><code>1.12.4</code></td>
        <td><code>CVE-2019-11358</code> (prototype pollution), <code>CVE-2020-11022</code>, <code>CVE-2020-11023</code> (XSS)</td></tr>
    <tr><td>Bootstrap</td><td><code>3.3.7</code></td>
        <td><code>CVE-2018-14041</code>, <code>CVE-2019-8331</code> (XSS)</td></tr>
    <tr><td>phpseclib</td><td><code>2.0.0</code></td>
        <td><code>CVE-2021-30130</code></td></tr>
    <tr><td>guzzlehttp/guzzle</td><td><code>6.3.0</code></td>
        <td><code>CVE-2019-13471</code></td></tr>
  </table>
</div>

<div class="alert alert-warning">
  Задание: найдите CVE для указанных версий в <a href="https://nvd.nist.gov/">nvd.nist.gov</a>
  и оцените, применима ли каждая из них к этому стеку.
</div>
<?php include 'footer.php'; ?>