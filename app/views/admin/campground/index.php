<?php

/**
 * Düşərgələr (ünvan: /admin/campground)
 * @var array $campgrounds
 * @var \core\Pagination $pagination
 * @var string $q
 */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h3 class="fw-bold mb-0">Düşərgələr</h3>
    <div class="d-flex gap-2">
        <form action="admin/campground" method="get" class="d-flex gap-2">
            <input type="search" name="q" class="form-control form-control-sm" placeholder="Ad və ya yer" value="<?= h($q); ?>">
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="admin/campground/add" class="btn btn-sm btn-danger text-nowrap"><i class="bi bi-plus-lg me-1"></i>Yeni düşərgə</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">
        <?php if (!$campgrounds): ?>
            <p class="text-muted small mb-0">Düşərgə tapılmadı.</p>
        <?php else: ?>
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th></th>
                        <th>Ad</th>
                        <th>Yer</th>
                        <th>Qiymət</th>
                        <th>Rəy</th>
                        <th>Əlavə etdi</th>
                        <th class="text-end">Əməliyyat</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php foreach ($campgrounds as $c): ?>
                        <tr>
                            <td><img src="<?= h($c['image'] ?: NO_IMAGE); ?>" class="admin-thumb" alt=""></td>
                            <td>
                                <a href="campground/<?= h($c['slug']); ?>" target="_blank" class="fw-semibold text-decoration-none"><?= h($c['title']); ?></a>
                                <div class="text-muted">/<?= h($c['slug']); ?></div>
                            </td>
                            <td><?= h($c['location']); ?></td>
                            <td class="text-nowrap"><?= (float) $c['price']; ?> AZN</td>
                            <td>
                                <?= (int) $c['reviews_count']; ?>
                                <?php if ($c['pending_count']): ?>
                                    <span class="badge bg-warning text-dark" title="Gözləyən">+<?= (int) $c['pending_count']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= h($c['username'] ?? '—'); ?></td>
                            <td class="text-end text-nowrap">
                                <a href="admin/campground/edit?id=<?= (int) $c['id']; ?>" class="btn btn-sm btn-outline-primary" title="Redaktə et"><i class="bi bi-pencil"></i></a>
                                <form action="admin/campground/delete" method="post" class="d-inline"
                                    onsubmit="return confirm('Düşərgə silinsin? Onun bütün rəyləri də silinəcək.');">
                                    <?= csrf_field(); ?><input type="hidden" name="id" value="<?= (int) $c['id']; ?>">
                                    <button class="btn btn-sm btn-outline-danger" title="Sil"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?= $pagination->getHtml(); ?>
