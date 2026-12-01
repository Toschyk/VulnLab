<?php require 'config.php';
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy'])) {
    $pid = (int)$_POST['product_id'];
    $qty = (int)$_POST['qty'];
    // VULNERABLE: нет проверки qty > 0 и qty <= stock
    $p = $mysqli->query("SELECT * FROM products WHERE id=$pid")->fetch_assoc();
    $total = $p['price'] * $qty;
    $mysqli->query("UPDATE products SET stock = stock - $qty WHERE id=$pid");
    $mysqli->query("INSERT INTO audit_log (user_id, action, entity, entity_id, details)
                    VALUES ({$_SESSION['user_id']}, 'buy', 'product', $pid, 'qty=$qty total=$total')");
    $msg = "Куплено $qty x {$p['name']} на сумму $total ₽";
}

$res = $mysqli->query("SELECT * FROM products");
include 'header.php';
?>
<h1>Магазин</h1>
<?php if (isset($msg)): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
<div class="card">
    <table class="table">
        <tr><th>Товар</th><th>Цена</th><th>Остаток</th><th>Купить</th></tr>
        <?php while ($p = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $p['name'] ?></td>
            <td><?= $p['price'] ?> ₽</td>
            <td><?= $p['stock'] ?></td>
            <td>
                <form method="post" style="display:flex;gap:.5rem">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input class="form-control" type="number" name="qty" value="1" style="width:80px">
                    <button class="btn btn-primary" name="buy">Купить</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php include 'footer.php'; ?>