<?php
    global $item;

    $baseUrlProductCard = "index.php?page=productDetail&id=";
?>

<div class="col-md-3">
    <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

        <a href="<?= $baseUrlProductCard ?><?= $item['id']; ?>">
            <img src="<?= $item['image']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="ảnh sản phẩm">
        </a>

        <div class="card-body d-flex flex-column">

            <h5 class="card-title fw-bold text-truncate">
                <a href="<?= $baseUrlProductCard ?><?= $item['id']; ?>"
                    class="text-decoration-none text-dark">
                    <?= $item['name']; ?>
                </a>
            </h5>

            <p class="card-text text-muted small flex-grow-1"
                style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                <?= $item['desc']; ?>
            </p>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="text-primary fw-bold fs-5">
                    <?= $item['price']; ?>
                </span>


                <a href="<?= $baseUrlProductCard ?><?= $item['id']; ?>"
                    class="btn btn-outline-primary rounded-pill px-3">
                    Mua
                </a>
            </div>

        </div>
    </div>
</div>