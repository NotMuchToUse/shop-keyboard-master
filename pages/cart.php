<?php
session_start();

include __DIR__ . "/../layouts/header.php";
include __DIR__ . "/../data/productData.php";

global $products;

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;

if ($action === 'add' && $id) {
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
    header("Location: index.php?page=cart");
    exit;
}

$cart = $_SESSION['cart'];
?>

<div class="container py-5">
    <h2>Giỏ hàng</h2>

    <?php if (empty($cart)): ?>
        <p>Chưa có sản phẩm</p>
    <?php else: ?>

    <table class="table">
        <thead>
            <tr>
                <th>Tên</th>
                <th>Số lượng</th>
                <th>Giá</th>
            </tr>
        </thead>
        <tbody>

            <?php foreach ($cart as $id => $qty): ?>
                <?php foreach ($products as $p): ?>
                    <?php if ($p['id'] == $id): ?>
                    <tr>
                        <td><?= $p['name']; ?></td>
                        <td><?= $qty; ?></td>
                        <td><?= $p['price']; ?></td>
                    </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endforeach; ?>

        </tbody>
    </table>

    <?php endif; ?>
</div>

<?php include __DIR__ . "/../layouts/footer.php"; ?>