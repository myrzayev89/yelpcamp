<?php

/**
 * Rəylər (ünvan: /admin/review?status=pending)
 * @var array $reviews
 * @var \core\Pagination $pagination
 * @var string $status   seçilmiş süzgəc (pending, approved, rejected, all)
 * @var array $counts    hər statusda neçə rəy
 */
$tabs = ['pending' => 'Gözləyir', 'approved' => 'Dərc olunub', 'rejected' => 'Rədd edilib', 'all' => 'Hamısı'];
?>
<h3 class="fw-bold mb-4">Rəylər</h3>

<!-- Statusa görə süzgəc -->
<ul class="nav nav-pills mb-3">
    <?php foreach ($tabs as $key => $title): ?>
        <li class="nav-item">
            <a class="nav-link <?= $key === $status ? 'active bg-danger' : 'text-dark'; ?>" href="admin/review?status=<?= $key; ?>">
                <?= $title; ?> <span class="badge <?= $key === $status ? 'bg-light text-dark' : 'bg-secondary'; ?>"><?= $counts[$key]; ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <?php if (!$reviews): ?>
            <p class="text-muted small mb-0">Bu bölmədə rəy yoxdur.</p>
        <?php else: ?>
            <?php $this->getPart('admin/review/_table', ['reviews' => $reviews]); ?>
        <?php endif; ?>
    </div>
</div>
<?= $pagination->getHtml(); ?>
