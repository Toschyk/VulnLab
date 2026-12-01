<?php require 'config.php';
include 'header.php';
$expected = [
    'X-Frame-Options'           => 'DENY',
    'X-Content-Type-Options'    => 'nosniff',
    'Content-Security-Policy'   => "default-src 'self'",
    'Referrer-Policy'           => 'strict-origin-when-cross-origin',
    'Strict-Transport-Security' => 'max-age=31536000',
];
$headers = getallheaders();
?>
<h1>Проверка security headers</h1>
<p class="muted">Сравнивает ваши HTTP-ответы с рекомендованными OWASP-заголовками.</p>
<div class="card card-table">
    <table class="table">
        <tr><th>Заголовок</th><th>Сейчас</th><th>Рекомендация</th></tr>
        <?php foreach ($expected as $h => $want): ?>
        <tr>
            <td><code class="inline"><?= $h ?></code></td>
            <td><?php
                $have = $headers[$h] ?? '';
                echo $have ? '<span class="badge badge-user">'.htmlspecialchars($have).'</span>'
                           : '<span class="badge badge-admin">отсутствует</span>';
            ?></td>
            <td><code class="inline"><?= htmlspecialchars($want) ?></code></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<div class="card">
    <h2>Как добавить (этап защиты)</h2>
    <pre class="output">// в header.php, ДО вывода HTML:
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'");
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Strict-Transport-Security: max-age=31536000'); // только на HTTPS</pre>
</div>
<?php include 'footer.php'; ?>