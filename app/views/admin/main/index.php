<?php

/**
 * Admin panelin əsas səhifəsi
 * @var array $stats    ['camps', 'pending_camps', 'users', 'pending', 'approved']
 * @var array $pending  son gözləyən rəylər
 */
$cards = [
    ['Düşərgələr', $stats['camps'], 'bi-tree', 'success', 'admin/campground'],
    ['Gözləyən düşərgələr', $stats['pending_camps'], 'bi-hourglass', 'warning', 'admin/campground?status=pending'],
    ['İstifadəçilər', $stats['users'], 'bi-people', 'primary', 'admin/user'],
    ['Gözləyən rəylər', $stats['pending'], 'bi-hourglass-split', 'warning', 'admin/review?status=pending'],
    ['Dərc olunmuş rəylər', $stats['approved'], 'bi-chat-left-text', 'danger', 'admin/review?status=approved'],
];
?>
<h3 class="fw-bold mb-4">Panel</h3>

<div class="row g-3 mb-4">
    <?php foreach ($cards as [$title, $value, $icon, $color, $url]): ?>
        <div class="col-sm-6 col-xl">
            <a href="<?= $url; ?>" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="fs-1 text-<?= $color; ?> me-3"><i class="bi <?= $icon; ?>"></i></div>
                        <div>
                            <div class="fs-3 fw-bold text-dark"><?= $value; ?></div>
                            <div class="small text-muted"><?= $title; ?></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Təsdiq gözləyən son rəylər</span>
        <a href="admin/review?status=pending" class="small text-danger text-decoration-none">Hamısı</a>
    </div>
    <div class="card-body">
        <?php if (!$pending): ?>
            <p class="text-muted small mb-0">Gözləyən rəy yoxdur.</p>
        <?php else: ?>
            <?php $this->getPart('admin/review/_table', ['reviews' => $pending]); ?>
        <?php endif; ?>
    </div>
</div>
