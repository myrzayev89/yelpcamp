<?php

/**
 * Düşərgələr (ünvan: /admin/campground)
 * @var array $campgrounds
 * @var \core\Pagination $pagination
 * @var string $q
 * @var array|null $owner  ?user_id= ilə süzülübsə həmin istifadəçi
 * @var string $status      seçilmiş status süzgəci (boş — hamısı)
 * @var array $counts       hər statusda neçə düşərgə
 */
use app\models\admin\Campground;

$tabs = ['pending' => 'Gözləyir', 'approved' => 'Dərc olunub', 'rejected' => 'Rədd edilib', '' => 'Hamısı'];
// Tab keçidlərində axtarış və istifadəçi filtri saxlanılır
$tabUrl = fn($key) => 'admin/campground?' . http_build_query(array_filter([
    'status' => $key, 'q' => $q, 'user_id' => $owner['id'] ?? null,
]));
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h3 class="fw-bold mb-0">
        Düşərgələr
        <?php if ($owner): ?>
            <span class="badge bg-light text-dark border fs-6 fw-normal align-middle">
                <?= h($owner['username']); ?> <a href="admin/campground" class="text-danger ms-1" title="Filtri sil"><i class="bi bi-x-lg"></i></a>
            </span>
        <?php endif; ?>
    </h3>
    <div class="d-flex gap-2">
        <form action="admin/campground" method="get" class="d-flex gap-2">
            <?php if ($owner): ?><input type="hidden" name="user_id" value="<?= (int) $owner['id']; ?>"><?php endif; ?>
            <?php if ($status): ?><input type="hidden" name="status" value="<?= h($status); ?>"><?php endif; ?>
            <input type="search" name="q" class="form-control form-control-sm" placeholder="Ad və ya yer" value="<?= h($q); ?>">
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="admin/campground/add<?= $owner ? '?user_id=' . (int) $owner['id'] : ''; ?>" class="btn btn-sm btn-danger text-nowrap"><i class="bi bi-plus-lg me-1"></i>Yeni düşərgə</a>
    </div>
</div>

<!-- Statusa görə süzgəc -->
<ul class="nav nav-pills mb-3">
    <?php foreach ($tabs as $key => $title): ?>
        <li class="nav-item">
            <a class="nav-link <?= $key === $status ? 'active bg-danger' : 'text-dark'; ?>" href="<?= h($tabUrl($key)); ?>">
                <?= $title; ?>
                <span class="badge <?= $key === $status ? 'bg-light text-dark' : 'bg-secondary'; ?>"><?= $key === '' ? array_sum($counts) : $counts[$key]; ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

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
                        <th>Status</th>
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
                            <td>
                                <?php [$stText, $stClass] = Campground::STATUSES[$c['status']] ?? ['—', 'bg-light']; ?>
                                <span class="badge <?= $stClass; ?>"><?= $stText; ?></span>
                            </td>
                            <td class="text-end text-nowrap">
                                <!-- Təsdiq / rədd (rəylərdəki kimi) -->
                                <?php if ($c['status'] !== 'approved'): ?>
                                    <form action="admin/campground/approve" method="post" class="d-inline">
                                        <?= csrf_field(); ?><input type="hidden" name="id" value="<?= (int) $c['id']; ?>">
                                        <button class="btn btn-sm btn-success" title="Dərc et"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                <?php endif; ?>
                                <?php if ($c['status'] !== 'rejected'): ?>
                                    <form action="admin/campground/reject" method="post" class="d-inline">
                                        <?= csrf_field(); ?><input type="hidden" name="id" value="<?= (int) $c['id']; ?>">
                                        <button class="btn btn-sm btn-outline-secondary" title="Rədd et"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                <?php endif; ?>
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
