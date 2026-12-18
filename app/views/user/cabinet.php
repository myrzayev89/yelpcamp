<?php

/**
 * Şəxsi kabinet (ünvan: /user/cabinet)
 * Dəyişənlər UserController::cabinetAction-dan gəlir:
 * @var array $user     giriş edən istifadəçi (id, username, email, role)
 * @var array $reviews  istifadəçinin rəyləri (camp_title, camp_slug, status ilə)
 * @var array $camps    istifadəçinin öz düşərgələri (reviews_count ilə)
 */

// Rəyin və düşərgənin statusu → rəngli nişan
$statuses = [
    'pending' => ['Təsdiq gözləyir', 'bg-warning text-dark'],
    'approved' => ['Dərc olunub', 'bg-success'],
    'rejected' => ['Rədd edilib', 'bg-secondary'],
];
?>
<h3 class="fw-bold mb-4"><i class="bi bi-person-circle me-2"></i>Kabinetim</h3>

<div class="row g-4">
    <!-- Sol: profil və şifrə -->
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">Profil</div>
            <div class="card-body">
                <form action="user/profile" method="post">
                    <?= csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">İstifadəçi adı</label>
                        <input type="text" name="username" class="form-control" value="<?= h($user['username']); ?>" required maxlength="50">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= h($user['email']); ?>" required maxlength="100">
                    </div>
                    <button class="btn btn-danger w-100">Yadda saxla</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Şifrəni dəyiş</div>
            <div class="card-body">
                <form action="user/password" method="post">
                    <?= csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Cari şifrə</label>
                        <input type="password" name="current" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Yeni şifrə</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Yeni şifrənin təkrarı</label>
                        <input type="password" name="password_confirm" class="form-control" required minlength="6">
                    </div>
                    <button class="btn btn-outline-danger w-100">Şifrəni dəyiş</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Sağ: düşərgələrim və rəylərim -->
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                <span>Düşərgələrim (<?= count($camps); ?>)</span>
                <a href="camp/add" class="btn btn-sm btn-danger"><i class="bi bi-plus-lg me-1"></i>Yeni düşərgə</a>
            </div>
            <div class="card-body">
                <?php if (!$camps): ?>
                    <p class="text-muted small mb-0">Hələ düşərgə əlavə etməmisiniz.</p>
                <?php endif; ?>

                <?php foreach ($camps as $i => $camp): ?>
                    <?php if ($i > 0): ?><hr class="text-muted"><?php endif; ?>
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?= h($camp['image'] ?: NO_IMAGE); ?>" alt="" class="rounded" style="width:72px;height:54px;object-fit:cover">
                        <div class="flex-grow-1">
                            <a href="campground/<?= h($camp['slug']); ?>" class="fw-semibold text-decoration-none"><?= h($camp['title']); ?></a>
                            <div class="small text-muted">
                                <i class="bi bi-geo-alt"></i> <?= h($camp['location']); ?> ·
                                <?= (float) $camp['price']; ?> AZN / gecə ·
                                <?= (int) $camp['reviews_count']; ?> rəy ·
                                <?= time_ago($camp['created_at']); ?>
                            </div>
                            <?php [$campStatus, $campClass] = $statuses[$camp['status']] ?? ['—', 'bg-light']; ?>
                            <span class="badge <?= $campClass; ?>"><?= $campStatus; ?></span>
                            <?php if ($camp['status'] === 'rejected'): ?>
                                <span class="small text-muted ms-1">— düzəliş edib yadda saxlasanız, yenidən təsdiqə göndəriləcək</span>
                            <?php endif; ?>
                        </div>
                        <div class="text-nowrap">
                            <a href="camp/edit?id=<?= (int) $camp['id']; ?>" class="btn btn-sm btn-outline-primary" title="Redaktə et"><i class="bi bi-pencil"></i></a>
                            <form action="camp/delete" method="post" class="d-inline"
                                onsubmit="return confirm('Düşərgə silinsin? Onun bütün rəyləri də silinəcək.');">
                                <?= csrf_field(); ?>
                                <input type="hidden" name="id" value="<?= (int) $camp['id']; ?>">
                                <button class="btn btn-sm btn-outline-secondary" title="Sil"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Rəylərim (<?= count($reviews); ?>)</div>
            <div class="card-body">
                <?php if (!$reviews): ?>
                    <p class="text-muted small mb-0">Hələ rəy yazmamısınız.</p>
                <?php endif; ?>

                <?php foreach ($reviews as $i => $review): ?>
                    <?php [$statusText, $statusClass] = $statuses[$review['status']] ?? ['—', 'bg-light']; ?>
                    <?php if ($i > 0): ?><hr class="text-muted"><?php endif; ?>
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <a href="campground/<?= h($review['camp_slug']); ?>" class="fw-semibold text-decoration-none">
                                <?= h($review['camp_title']); ?>
                            </a>
                            <div class="small text-warning"><?= stars($review['rating']); ?></div>
                            <p class="small text-secondary mb-1"><?= nl2br(h($review['body'])); ?></p>
                            <span class="badge <?= $statusClass; ?>"><?= $statusText; ?></span>
                            <span class="small text-muted ms-2"><?= time_ago($review['created_at']); ?></span>
                        </div>
                        <!-- Öz rəyini silmək -->
                        <form action="review/delete" method="post" onsubmit="return confirm('Rəy silinsin?');">
                            <?= csrf_field(); ?>
                            <input type="hidden" name="id" value="<?= (int) $review['id']; ?>">
                            <button class="btn btn-sm btn-outline-secondary" title="Sil"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
