<?php

/**
 * Əsas səhifə (ünvan: /)
 * Dəyişənlər MainController::indexAction-dan gəlir (View::render içində extract() ilə):
 * @var array $campgrounds             bu səhifənin kampları (rating_count, rating_avg ilə)
 * @var \core\Pagination $pagination  səhifələmə
 * @var int $total                     axtarışa uyğun cəmi kamp sayı
 * @var string $q                      axtarış sözü
 */
?>
<?php if ($q !== ''): ?>
    <!-- Axtarış nəticəsi haqqında qısa məlumat -->
    <p class="text-muted">
        "<strong><?= h($q); ?></strong>" üzrə <?= $total; ?> nəticə tapıldı.
        <a href="<?= PATH; ?>" class="text-danger text-decoration-none ms-1">Axtarışı təmizlə</a>
    </p>
<?php endif; ?>

<?php if (!$campgrounds): ?>
    <div class="text-center text-muted py-5">
        <i class="bi bi-search fs-1 d-block mb-2"></i>
        Heç bir düşərgə tapılmadı.
    </div>
<?php endif; ?>

<!-- Campgrounds Grid -->
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php foreach ($campgrounds as $campground): ?>
        <div class="col">
            <div class="card h-100 shadow-sm custom-card">
                <img src="<?= h($campground['image'] ?: NO_IMAGE); ?>"
                    class="card-img-top camp-card-img" alt="<?= h($campground['title']); ?>" />
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title fs-6 fw-bold">
                            <a href="campground/<?= h($campground['slug']); ?>" class="text-decoration-none text-primary stretched-link">
                                <?= h($campground['title']); ?>
                            </a>
                        </h5>
                        <span class="text-muted small"><?= (float) $campground['price']; ?> AZN</span>
                    </div>
                    <div class="d-flex align-items-center small">
                        <div class="text-warning me-2">
                            <?= stars($campground['rating_avg']); ?>
                        </div>
                        <span class="text-dark"><?= (int) $campground['rating_count']; ?> Rəy</span>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Səhifələr (1 2 3 ...) -->
<?= $pagination->getHtml(); ?>
