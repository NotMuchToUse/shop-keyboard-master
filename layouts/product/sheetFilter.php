<?php
    global $filters;

    $gaming = "Gaming";
    $vanPhong = "Văn Phòng";
    $linear = "Linear";
    $tactile = "Tactile";
?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="filterOffcanvas">
    <div class="offcanvas-header border-bottom">
        <h5 class="fw-bold">Lọc Sản Phẩm</h5>
        <button class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">

        <h6 class="fw-bold">Nhu cầu</h6>

        <div class="form-check">
            <label class="form-check-label">
                <input class="form-check-input filter-checkbox" type="checkbox" value="Gaming"
                        <?= in_array($gaming, $filters) ? 'checked' : '' ?>>
                <?= $gaming ?>
            </label>
        </div>

        <div class="form-check">
            <label class="form-check-label">
                <input class="form-check-input filter-checkbox" type="checkbox" value="Văn phòng"
                        <?= in_array($vanPhong, $filters) ? 'checked' : '' ?>>
                <?= $vanPhong ?>
            </label>
        </div>

        <h6 class="fw-bold mt-4">Switch</h6>

        <div class="form-check">
            <label class="form-check-label">
                <input class="form-check-input filter-checkbox" type="checkbox" value="Linear"
                        <?= in_array($linear, $filters) ? 'checked' : '' ?>>
                <?= $linear ?>
            </label>
        </div>

        <div class="form-check">
            <label class="form-check-label">
                <input class="form-check-input filter-checkbox" type="checkbox" value="Tactile"
                        <?= in_array($tactile, $filters) ? 'checked' : '' ?>>
                <?= $tactile ?>
            </label>
        </div>

    </div>

    <div class="p-3 border-top">
        <button class="btn btn-primary w-100" onclick="applyFilters()">
            Áp dụng
        </button>
    </div>
</div>