<?php
session_start();

include __DIR__ . "/../layouts/header.php";
include __DIR__ . "/../data/productData.php";

global $products;
$baseUrlProductDetail = "index.php?page=cart&action=add&id=";

$id = $_GET['id'] ?? null;
$product = null;

foreach ($products as $item) {
    if ($item['id'] == $id) {
        $product = $item;
        break;
    }
}
?>

<div class="container py-5">
    <?php if ($product): ?>

    <div class="row">
        <div class="col-md-6">
            <img src="<?= $product['image']; ?>" class="img-fluid rounded" alt="ảnh sản phẩm">
        </div>

        <div class="col-md-6">
            <h2><?= $product['name']; ?></h2>
            <p class="text-muted"><?= $product['desc']; ?></p>
            <h4 class="text-primary"><?= $product['price']; ?></h4>

            <a href="<?= $baseUrlProductDetail ?><?= $product['id']; ?>" class="btn btn-primary mt-3">
                Thêm vào giỏ hàng
            </a>
        </div>
    </div>

    <?php else: ?>
    <h3>Không tìm thấy sản phẩm</h3>
    <?php endif; ?>
</div>

<?php include __DIR__ . "/../layouts/footer.php"; ?>