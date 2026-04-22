<?php
    global $totalPages, $p, $filterParam, $sort, $keyword;

    $baseUrlPag = "?page=product&sort=" . urlencode($sort) . "&keyword=" . urlencode($keyword);

if ($totalPages > 1): ?>
    <nav class="mt-5">
        <ul class="pagination justify-content-center">

            <li class="page-item <?= ($p <= 1) ? 'disabled' : '' ?>">
                <a class="page-link"
                    href="<?= $baseUrlPag ?><?= $filterParam ?>&p=<?= $p - 1 ?>">
                    Trước
                </a>
            </li>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $p ? 'active' : '') ?>">
                    <a class="page-link"
                        href="<?= $baseUrlPag ?><?= $filterParam ?>&p=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?= ($p >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link"
                    href="<?= $baseUrlPag ?><?= $filterParam ?>&p=<?= $p + 1 ?>">
                    Sau
                </a>
            </li>

        </ul>
    </nav>
<?php  endif; ?>