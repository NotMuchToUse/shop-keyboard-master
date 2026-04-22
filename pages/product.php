<?php
include __DIR__ . "/../layouts/header.php";
include __DIR__ . "/../data/productData.php";
global $products;

$keyword = $_GET['keyword'] ?? '';
$sort = $_GET['sort'] ?? '';
$p = (int)($_GET['p'] ?? 1);
$filterStr = $_GET['filter'] ?? '';
$filters = $filterStr ? explode(',', $filterStr) : [];

// SEARCH
if (!empty($keyword)) {
    $products = array_filter($products, function ($item) use ($keyword) {
        return stripos($item['name'], $keyword) !== false || stripos($item['desc'], $keyword) !== false;
    });
}

// FILTER
if (!empty($filters)) {
    $products = array_filter($products, function ($item) use ($filters) {
        foreach ($filters as $f) {
            if (stripos($item['name'], $f) !== false || stripos($item['desc'], $f) !== false) {
                return true;
            }
        }
        return false;
    });
}

// SORT
if ($sort == 'price_asc') {
    usort($products, fn($a, $b) => (int)str_replace(['.', 'đ'], '', $a['price']) <=> (int)str_replace(['.', 'đ'], '', $b['price']));
} elseif ($sort == 'price_desc') {
    usort($products, fn($a, $b) => (int)str_replace(['.', 'đ'], '', $b['price']) <=> (int)str_replace(['.', 'đ'], '', $a['price']));
}

// PAGINATION
$perPage = 8;
$totalProducts = count($products);
$totalPages = ceil($totalProducts / $perPage);

if ($p > $totalPages && $totalPages > 0) $p = $totalPages;

$currentProducts = array_slice($products, ($p - 1) * $perPage, $perPage);
$filterParam = !empty($filterStr) ? '&filter=' . urlencode($filterStr) : '';
?>

<main class="py-4">
    <section class="container">

        <?php include __DIR__ . '../../layouts/product/headerProduct.php'; ?>

        <hr class="border border-secondary border-3 opacity-25">

        <div class="mb-4">
            <span class="fw-bold">
                Hiển thị <?= count($currentProducts); ?> / <?= $totalProducts; ?> sản phẩm
            </span>
        </div>

        <!-- Render sản phẩm -->
        <div class="row g-4">
            <?php if (count($currentProducts) > 0): ?>
                <?php foreach ($currentProducts as $item): ?>
                    <?php include __DIR__ . '../../layouts/product/productCard.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <h3 class="text-muted">Không tìm thấy sản phẩm nào phù hợp!</h3>
                </div>
            <?php endif; ?>
        </div>

        <!-- Phân trang -->
        <?php include __DIR__ . '../../layouts/product/pagination.php'; ?>

    </section>
</main>

<?php include __DIR__ . '../../layouts/product/sheetFilter.php'; ?>
<?php include __DIR__ . "/../layouts/footer.php"; ?>