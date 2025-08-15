<?php
declare(strict_types=1);
/** @var array $categories */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-3">
            <h5>Categories</h5>
            <ul class="list-group mb-3" id="category-list">
                <li class="list-group-item category-item" data-id="all">All</li>
                <?php foreach ($categories as $cat): ?>
                    <li class="list-group-item category-item" data-id="<?= (int)$cat['id'] ?>">
                        <?= htmlspecialchars($cat['name']) ?> (<?= (int)$cat['count'] ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
            <h5>Sort by</h5>
            <div class="dropdown mb-3">
                <button class="btn btn-secondary dropdown-toggle w-100" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    Price: Low to High
                </button>
                <ul class="dropdown-menu w-100" aria-labelledby="sortDropdown">
                    <li><a class="dropdown-item" href="#" data-sort="price_asc">Price: Low to High</a></li>
                    <li><a class="dropdown-item" href="#" data-sort="name_asc">Name: A-Z</a></li>
                    <li><a class="dropdown-item" href="#" data-sort="date_desc">Newest</a></li>
                </ul>
            </div>
        </div>
        <div class="col-md-9">
            <div class="row" id="products"></div>
        </div>
    </div>
</div>
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" id="modal-content"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js" defer></script>
<script src="assets/js/modal.js" defer></script>
</body>
</html>
