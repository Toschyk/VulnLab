<?php require 'config.php';
include 'header.php';

// Собираем «опасные» настройки через ini_get
$checks = [
    ['display_errors',    '0',       'Ошибки не должны показываться пользователю (утечка путей и SQL)'],
    ['expose_php',        'Off',     'Заголовок X-Powered-By выдаёт версию PHP'],
    ['allow_url_include', 'Off',     'Разрешает include из URL — прямой путь к LFI→RCE'],
    ['allow_url_fopen',   'On',      'Нужно для file_get_contents из URL (используется в fetch.php)'],
    ['open_basedir',      'задан',   'Ограничивает PHP файловой системой проекта'],
    ['disable_functions', 'system,exec,passthru,shell_exec', 'Убирает command injection (ping.php, upload.php)'],
    ['session.cookie_httponly', 'On', 'Cookie недоступна для JS — защита от XSS-кражи сессии'],
    ['session.cookie_secure',   'On', 'Cookie только по HTTPS — защита от MitM'],
    ['session.use_strict_mode', 'On', 'Защита от session fixation'],
    ['session.cookie_samesite', 'Strict', 'Защита от CSRF через сторонние сайты'],
    ['expose_php',              'Off', 'Скрыть версию PHP из заголовков'],
];

// «Риски» по версии PHP
$phpVersion = PHP_VERSION;
$versionRisks = [];
if (version_compare($phpVersion, '8.1.11', '<=') && version_compare($phpVersion, '8.1.0', '>=')) {
    $versionRisks[] = 'PHP 8.1.0–8.1.11: CVE-2022-37454 (переполнение в hash_update)';
}
if (version_compare($phpVersion, '8.1.0', '<') && version_compare($phpVersion, '8.1.0-dev', '>=')) {
    $versionRisks[] = 'PHP < 8.1.0: не поддерживается с ноября 2024';
}

// «Риски» по модулям
$modules = get_loaded_extensions();
$risky = [];
if (in_array('curl', $modules)) $risky[] = 'curl — открыт наружу (SSRF в fetch.php)';
if (in_array('gd', $modules))   $risky[] = 'gd — обработка картинок (ImageTragick, если старая)';
if (in_array('soap', $modules)) $risky[] = 'soap — XXE-риск';
?>

<div class="page-header">
    <h1>Security-отчёт</h1>
    <a class="btn btn-ghost" href="info_raw.php" target="_blank">Полный phpinfo()</a>
</div>

<div class="alert alert-warning">
    ⚠️ Эта страница — <b>security misconfiguration</b> (OWASP A05). В реальном приложении
    такой отчёт должен быть доступен <b>только</b> локально или за авторизацией.
</div>

<h2>Версия PHP</h2>
<div class="card">
    <div class="row row-2">
        <div class="stat">
            <div class="stat-value"><?= $phpVersion ?></div>
            <div class="stat-label">PHP version</div>
        </div>
        <div class="stat">
            <div class="stat-value"><?= php_uname('s') ?> <?= php_uname('r') ?></div>
            <div class="stat-label">OS</div>
        </div>
        <div class="stat">
            <div class="stat-value"><?= $_SERVER['SERVER_SOFTWARE'] ?? 'unknown' ?></div>
            <div class="stat-label">Web server</div>
        </div>
        <div class="stat">
            <div class="stat-value"><?= date('Y-m-d') ?></div>
            <div class="stat-label">Дата отчёта</div>
        </div>
    </div>

    <?php if (!empty($versionRisks)): ?>
        <div class="alert alert-danger" style="margin-top:1rem">
            <b>Известные CVE для этой версии PHP:</b>
            <ul class="list-plain">
                <?php foreach ($versionRisks as $r): ?>
                    <li><?= htmlspecialchars($r) ?></li>
                <?php endforeach; ?>
            </ul>
            <a href="https://nvd.nist.gov/vuln/search/results?form_type=Basic&results_type=overview&query=PHP+<?= $phpVersion ?>&search_type=all" target="_blank">
                → Поиск в NVD
            </a>
        </div>
    <?php endif; ?>
</div>

<h2>Настройки безопасности</h2>
<div class="card card-table">
    <table class="table">
        <tr><th>Параметр</th><th>Текущее</th><th>Рекомендация</th><th>Зачем</th></tr>
        <?php foreach ($checks as [$name, $recommended, $why]):
            $current = ini_get($name);
            $isBad = ($current === '' && $recommended !== 'On') || stripos($current, $recommended) === false;
        ?>
        <tr>
            <td><code class="inline"><?= $name ?></code></td>
            <td><span class="badge <?= $isBad ? 'badge-admin' : 'badge-user' ?>"><?= htmlspecialchars($current ?: '(пусто)') ?></span></td>
            <td><code class="inline"><?= $recommended ?></code></td>
            <td class="muted" style="font-size:.85rem"><?= $why ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php if (!empty($risky)): ?>
<h2>Загруженные модули с риском</h2>
<div class="card">
    <ul class="list-plain">
        <?php foreach ($risky as $r): ?><li><?= htmlspecialchars($r) ?></li><?php endforeach; ?>
    </ul>
    <p class="muted" style="margin-bottom:0;font-size:.85rem">
        Полный список: <?= count($modules) ?> модулей — см. <a href="info_raw.php">phpinfo</a>.
    </p>
</div>
<?php endif; ?>

<h2>Что делать (этап защиты)</h2>
<div class="card">
    <p class="muted">Настройки в <code class="inline">php.ini</code>, которые студенты должны изменить:</p>
    <pre class="output">display_errors = Off
expose_php = Off
allow_url_include = Off
disable_functions = system,exec,passthru,shell_exec,proc_open,popen
session.cookie_httponly = On
session.cookie_secure = On
session.use_strict_mode = On
session.cookie_samesite = Strict
open_basedir = "C:/Users/iai/Desktop/OBBWP/OSPanel/domains/localhost"</pre>
</div>

<?php include 'footer.php'; ?>