<?php

/**
 * Əsas səhifə (ünvan: /)
 * Dəyişən MainController::indexAction-dan gəlir (View::render içində extract() ilə):
 * @var \RedBeanPHP\OODBBean[] $campgrounds  bütün kamplar
 */
?>
<!-- Campgrounds Grid -->
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php foreach ($campgrounds as $campground): ?>
        <div class="col">
            <div class="card h-100 shadow-sm custom-card">
                <img src="<?= $campground->image; ?>"
                    class="card-img-top camp-card-img" alt="Greasy Grove" />
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title fs-6 fw-bold">
                            <a href="campground/<?= $campground->slug ?>" class="text-decoration-none text-primary stretched-link">
                                <?= $campground->title; ?>
                            </a>
                        </h5>
                        <span class="text-muted small"><?= $campground->price; ?></span>
                    </div>
                    <div class="d-flex align-items-center small">
                        <div class="text-warning me-2">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                            <i class="bi bi-star"></i>
                        </div>
                        <span class="text-dark">2 Rəy</span>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>