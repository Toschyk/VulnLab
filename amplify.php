<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }

if (isset($_GET['go'])) {
    // VULNERABLE: самоусиление — один запрос порождает 100 параллельных
    $mh = curl_multi_init();
    $handles = [];
    $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/heavy.php?mode=slow';
    for ($i = 0; $i < 100; $i++) {
        $ch = curl_init($base);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 65);
        curl_multi_add_handle($mh, $ch);
        $handles[] = $ch;
    }
    do {
        curl_multi_exec($mh, $running);
        curl_multi_select($mh, 0.1);
    } while ($running > 0);
    foreach ($handles as $ch) { curl_multi_remove_handle($mh, $ch); curl_close($ch); }
    curl_multi_close($mh);
    echo '<p>100 подзапросов завершены.</p>';
    exit;
}

include 'header.php';
?>
<h1>Self-amplification</h1>
<p class="muted">Один запрос к этой странице порождает 100 запросов к <code>heavy.php?mode=slow</code>.</p>

<div class="alert alert-danger">
  🔴 Запускать только когда Apache готов к деградации. После запуска
  <code>http://localhost/</code> может не открываться 60+ секунд.
</div>

<div class="card">
  <a class="btn btn-primary" href="?go=1" onclick="return confirm('Точно? Apache может лечь на минуту.')">Запустить</a>
</div>
<?php include 'footer.php'; ?>