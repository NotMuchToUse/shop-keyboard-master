<?php
    global $keyword, $sort;
?>
<div class="d-flex justify-content-between align-self-center flex-wrap gap-3">
    <div class="d-flex flex-column">
        <label for="searchInput" class="fw-bold mb-1">Tìm sản phẩm:</label>
        <div class="input-group mb-3">
            <button class="btn btn-outline-secondary" type="button" onclick="applyFilters()">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <input type="text" id="searchInput" class="form-control" value="<?= htmlspecialchars($keyword) ?>"
            onkeypress="handleEnter(event)">
        </div>
    </div>

    <div class="d-flex gap-3">

        <div class="d-flex flex-column">
            <label for="sortSelect" class="fw-bold mb-1">Sắp xếp:</label>
            <select id="sortSelect" class="form-select" onchange="applyFilters()">
                <option value="">Mặc định</option>
                <option value="price_asc" <?= ($sort == 'price_asc' ? 'selected' : '') ?>>
                    Giá: Thấp đến cao
                </option>
                <option value="price_desc" <?= ($sort == 'price_desc' ? 'selected' : '') ?>>
                    Giá: Cao đến thấp
                </option>
            </select>
        </div>

        <div class="d-flex flex-column">
            <span class="fw-bold mb-1">Bộ lọc:</span>
            <button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas">
                <i class="fa-solid fa-filter"></i> Lọc
            </button>
        </div>

    </div>
</div>