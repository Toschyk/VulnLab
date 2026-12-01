<?php require 'config.php';
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403); exit('Только для администратора');
}

$solutions = [
    1 => [
        'title'    => 'SQL-инъекция при логине',
        'file'     => 'auth.php',
        'owasp'    => 'A03:2021 — Injection',
        'cwe'      => 'CWE-89',
        'severity' => 'critical',
        'difficulty' => 'easy',
        'desc'     => 'Логин и пароль подставляются в SQL-запрос через конкатенацию. Атакующий может залогиниться как admin, не зная пароля.',
        'vuln_code'   => <<<'PHP'
$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password' LIMIT 1";
$res = $mysqli->query($sql);
PHP,
        'fix_code'    => <<<'PHP'
$stmt = $mysqli->prepare("SELECT id, password FROM users WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
if ($u && password_verify($password, $u['password'])) {
    $_SESSION['user_id'] = (int)$u['id'];
}
PHP,
        'why' => 'Prepared statement разделяет код и данные. Параметр username не может изменить структуру запроса. Плюс — пароль теперь проверяется через password_verify(), а не сравнивается в SQL.',
        'payload' => "admin' -- ",
        'links'   => ['https://owasp.org/Top10/A03_2021-Injection/'],
    ],
    // 2, 3, 4... по аналогии
];

// Загружаем прогресс из challenges.php
$done = $_SESSION['challenges_done'] ?? [];

// Фильтры
$filterOwasp = $_GET['owasp'] ?? '';
$filterDiff  = $_GET['diff'] ?? '';
$search      = trim($_GET['q'] ?? '');

// Экспорт в Markdown
if (isset($_GET['export'])) {
    header('Content-Type: text/markdown; charset=utf-8');
    header('Content-Disposition: attachment; filename="vulnlab_solutions.md"');
    echo "# VulnLab — решения\n\n";
    foreach ($solutions as $id => $s) {
        echo "## #$id — {$s['title']}\n\n";
        echo "**Файл:** `{$s['file']}` · **OWASP:** {$s['owasp']} · **CWE:** {$s['cwe']}\n\n";
        echo "{$s['desc']}\n\n";
        echo "**Payload:** `{$s['payload']}`\n\n";
        echo "### Уязвимо\n```php\n{$s['vuln_code']}\n```\n\n";
        echo "### Безопасно\n```php\n{$s['fix_code']}\n```\n\n";
        echo "**Почему:** {$s['why']}\n\n---\n\n";
    }
    exit;
}

include 'header.php';
?>
<style>
.sev-critical { color: #ef4444; font-weight: 600; }
.sev-high     { color: #f59e0b; font-weight: 600; }
.sev-medium   { color: #eab308; }
.sev-low      { color: #10b981; }
.solution-locked {
    padding: 2rem; text-align: center; color: var(--muted);
    background: var(--panel-2); border-radius: 8px;
    border: 1px dashed var(--border);
}
.code-tabs { display: flex; gap: .25rem; margin-bottom: .5rem; }
.code-tab {
    padding: .35rem .75rem; border-radius: 6px 6px 0 0;
    background: var(--panel-2); color: var(--muted);
    cursor: pointer; font-size: .85rem; border: none;
}
.code-tab.active { background: var(--bg); color: var(--accent); }
.code-panel { display: none; }
.code-panel.active { display: block; }
</style>

<div class="page-header">
    <h1>Решения</h1>
    <a class="btn btn-ghost" href="?export=1">Экспорт в Markdown</a>
</div>

<div class="card">
    <form method="get" class="flex" style="flex-wrap:wrap;gap:.5rem">
        <input class="form-control" name="q" value="<?= htmlspecialchars($search) ?>"
               placeholder="Поиск по названию или файлу..." style="flex:1;min-width:200px">
        <select class="form-control" name="owasp" style="width:auto">
            <option value="">Все OWASP</option>
            <?php foreach (array_unique(array_column($solutions, 'owasp')) as $o): ?>
                <option <?= $o === $filterOwasp ? 'selected' : '' ?>><?= $o ?></option>
            <?php endforeach; ?>
        </select>
        <select class="form-control" name="diff" style="width:auto">
            <option value="">Любая сложность</option>
            <option value="easy"   <?= $filterDiff === 'easy' ? 'selected' : '' ?>>Easy</option>
            <option value="medium" <?= $filterDiff === 'medium' ? 'selected' : '' ?>>Medium</option>
            <option value="hard"   <?= $filterDiff === 'hard' ? 'selected' : '' ?>>Hard</option>
        </select>
        <button class="btn btn-primary">Фильтр</button>
    </form>
</div>

<?php foreach ($solutions as $id => $s):
    if ($filterOwasp && $s['owasp'] !== $filterOwasp) continue;
    if ($filterDiff && $s['difficulty'] !== $filterDiff) continue;
    if ($search && stripos($s['title'] . ' ' . $s['file'], $search) === false) continue;
    $isDone = isset($done[$id]);
?>
<div class="card <?= $isDone ? 'card-success' : '' ?>">
    <div style="display:flex;justify-content:space-between;align-items:start;gap:1rem;flex-wrap:wrap">
        <div>
            <h2 style="margin:0 0 .25rem 0">
                #<?= $id ?> — <?= htmlspecialchars($s['title']) ?>
                <?php if ($isDone): ?><span class="badge badge-user">✓ пройдено</span><?php endif; ?>
            </h2>
            <div class="muted" style="font-size:.85rem">
                Файл: <code class="inline"><?= $s['file'] ?></code> ·
                OWASP: <code class="inline"><?= $s['owasp'] ?></code> ·
                CWE: <a href="https://cwe.mitre.org/data/definitions/<?= preg_replace('/\D/', '', $s['cwe']) ?>.html" target="_blank"><?= $s['cwe'] ?></a>
            </div>
        </div>
        <div style="text-align:right">
            <div class="sev-<?= $s['severity'] ?>"><?= strtoupper($s['severity']) ?></div>
            <div class="muted" style="font-size:.75rem">сложность: <?= $s['difficulty'] ?></div>
        </div>
    </div>

    <p style="margin:1rem 0"><?= htmlspecialchars($s['desc']) ?></p>

    <?php if ($isDone): ?>
        <div style="margin-bottom:1rem">
            <b>Payload для проверки:</b>
            <code class="inline"><?= htmlspecialchars($s['payload']) ?></code>
        </div>

        <div class="code-tabs">
            <button class="code-tab active" data-target="vuln-<?= $id ?>">❌ Уязвимо</button>
            <button class="code-tab" data-target="fix-<?= $id ?>">✅ Безопасно</button>
        </div>
        <pre class="output code-panel active" id="vuln-<?= $id ?>"><?= htmlspecialchars($s['vuln_code']) ?></pre>
        <pre class="output code-panel" id="fix-<?= $id ?>"><?= htmlspecialchars($s['fix_code']) ?></pre>

        <div class="alert alert-success" style="margin-top:1rem">
            <b>Почему это работает:</b> <?= htmlspecialchars($s['why']) ?>
        </div>
        <?php foreach ($s['links'] as $l): ?>
            <a href="<?= $l ?>" target="_blank" class="muted" style="font-size:.85rem">→ <?= $l ?></a>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="solution-locked">
            🔒 Решение скрыто. Сначала пройдите задание в
            <a href="challenges.php">карте заданий</a>.
        </div>
    <?php endif; ?>
</div>
<?php endforeach; ?>

<script>
document.querySelectorAll('.code-tab').forEach(tab => {
    tab.addEventListener('click', () => {
        const card = tab.closest('.card');
        card.querySelectorAll('.code-tab').forEach(t => t.classList.remove('active'));
        card.querySelectorAll('.code-panel').forEach(p => p.classList.remove('active'));
        tab.classList.add('active');
        document.getElementById(tab.dataset.target).classList.add('active');
    });
});
</script>
<?php include 'footer.php'; ?>