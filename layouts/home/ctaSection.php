<?php
    $srcImgCtaSection = "//rkgamingstore.com/cdn/shop/files/Keyboards_Buying_Guide-banner_894c81ab-5f4e-40d5-8789-6d86d0f12420.webp?v=1755496808&amp";
    $altImgCtaSection = "Mua phím cơ";
    $titleCtaSection = "Chọn phím cơ đúng gu";
    $descCtaSection = "Khám phá bộ sưu tập bàn phím custom độc đáo";
    $hrefCtaSection = "index.php?page=product";
?>


<section class="position-relative">
    <picture>
        <source media="(min-width: 1001px)"
            srcset="<?= $srcImgCtaSection ?>;width=3840">
        <source media="(max-width: 1000px)"
            srcset="<?= $srcImgCtaSection ?>;width=1125">

        <img src="<?= $srcImgCtaSection ?>;width=3840"
            alt="<?= $altImgCtaSection ?>" class="img-fluid w-100" loading="lazy">
    </picture>


    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
        <div class="w-100 container">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="display-3 fw-bold"><?= $titleCtaSection ?></h1>
                    <p class="lead mb-4"><?= $descCtaSection ?></p>
                    <a href="<?= $hrefCtaSection ?>" class="btn btn-primary btn-lg rounded-pill px-5 shadow">Mua Ngay</a>
                </div>
            </div>
        </div>
    </div>
</section>