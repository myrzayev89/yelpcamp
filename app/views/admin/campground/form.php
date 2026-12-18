<?php

/**
 * Düşərgə forması — əlavə (/admin/campground/add) və redaktə (/admin/campground/edit?id=3)
 * @var array $campground  sahələrin dəyərləri
 * @var array $amenities   bütün imkanlar
 * @var int[] $selected    seçilmiş imkanların ID-ləri
 * @var int $id            redaktədə düşərgənin ID-si, yenidə 0
 * @var array $users       bütün istifadəçilər ("Sahibi" seçimi — yalnız admin paneldə)
 * @var int $userId        seçilmiş sahib
 *
 * Bu forma istifadəçinin kabinetində də işlənir (app/views/camp/form.php):
 * orada $base = 'camp', $backUrl = 'user/cabinet' verilir, $users yoxdur (sahib — özü)
 */
$base = $base ?? 'admin/campground';
$backUrl = $backUrl ?? 'admin/campground';
$users = $users ?? [];
$v = fn($name) => h((string) ($campground[$name] ?? ''));
$action = $id ? "{$base}/edit?id={$id}" : "{$base}/add";
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><?= $id ? 'Düşərgəni redaktə et' : 'Yeni düşərgə'; ?></h3>
    <div class="d-flex gap-2">
        <?php if ($id && !empty($campground['slug'])): ?>
            <a href="campground/<?= $v('slug'); ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye me-1"></i>Saytda bax</a>
        <?php endif; ?>
        <a href="<?= $backUrl; ?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-arrow-left me-1"></i><?= $users ? 'Siyahı' : 'Kabinetim'; ?></a>
    </div>
</div>

<!-- enctype — şəkil faylı göndərmək üçün lazımdır -->
<form action="<?= $action; ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field(); ?>
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Ad *</label>
                            <input type="text" name="title" class="form-control" value="<?= $v('title'); ?>" required maxlength="150">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Qiymət (AZN / gecə) *</label>
                            <input type="number" name="price" class="form-control" value="<?= $v('price'); ?>" required min="0" step="0.01">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Slug (ünvan)</label>
                            <div class="input-group">
                                <span class="input-group-text">/campground/</span>
                                <input type="text" name="slug" class="form-control" value="<?= $v('slug'); ?>" maxlength="150" placeholder="boş qalsa addan düzəlir">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Açıqlama *</label>
                            <textarea name="description" class="form-control" rows="6" required><?= $v('description'); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Yer *</label>
                            <input type="text" name="location" class="form-control" value="<?= $v('location'); ?>" required maxlength="255" placeholder="Qəbələ, Azərbaycan">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">En dairəsi</label>
                            <input type="text" name="latitude" class="form-control" value="<?= $v('latitude'); ?>" placeholder="40.98">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Uzunluq dairəsi</label>
                            <input type="text" name="longitude" class="form-control" value="<?= $v('longitude'); ?>" placeholder="47.85">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Rezervasiya: ayından</label>
                            <select name="season_from" class="form-select">
                                <option value="">—</option>
                                <?php for ($m = 1; $m <= 12; $m++): ?>
                                    <option value="<?= $m; ?>" <?= (string) $m === (string) ($campground['season_from'] ?? '') ? 'selected' : ''; ?>><?= month_name($m); ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">ayına qədər</label>
                            <select name="season_to" class="form-select">
                                <option value="">—</option>
                                <?php for ($m = 1; $m <= 12; $m++): ?>
                                    <option value="<?= $m; ?>" <?= (string) $m === (string) ($campground['season_to'] ?? '') ? 'selected' : ''; ?>><?= month_name($m); ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Telefon</label>
                            <input type="text" name="phone" class="form-control" value="<?= $v('phone'); ?>" maxlength="30" placeholder="+994 50 000 00 00">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <?php if ($users): ?>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-semibold small">Sahibi (istifadəçi) *</div>
                <div class="card-body">
                    <select name="user_id" class="form-select form-select-sm" required>
                        <option value="">— seçin —</option>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= (int) $u['id']; ?>" <?= (int) $u['id'] === $userId ? 'selected' : ''; ?>>
                                <?= h($u['username']); ?><?= $u['role'] === 'admin' ? ' (admin)' : ''; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Düşərgə bu istifadəçinin adına yazılır və onun panelində görünür.</div>
                </div>
            </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-semibold small">Şəkil *</div>
                <div class="card-body">
                    <?php if (!empty($campground['image'])): ?>
                        <img src="<?= $v('image'); ?>" class="img-fluid rounded mb-3" alt="">
                    <?php endif; ?>
                    <label class="form-label small">Fayl yüklə (JPG, PNG, WEBP, ≤ 2 MB)</label>
                    <input type="file" name="image_file" class="form-control form-control-sm mb-3" accept="image/jpeg,image/png,image/webp">
                    <label class="form-label small">və ya şəklin ünvanı</label>
                    <input type="text" name="image" class="form-control form-control-sm" value="<?= $v('image'); ?>" placeholder="https://...">
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-semibold small">İmkanlar</div>
                <div class="card-body">
                    <?php foreach ($amenities as $amenity): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="amenities[]" value="<?= (int) $amenity['id']; ?>"
                                id="am<?= (int) $amenity['id']; ?>" <?= in_array((int) $amenity['id'], $selected, true) ? 'checked' : ''; ?>>
                            <label class="form-check-label small" for="am<?= (int) $amenity['id']; ?>">
                                <i class="bi <?= h($amenity['icon'] ?: 'bi-check2'); ?> me-1"></i><?= h($amenity['title']); ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <button class="btn btn-danger w-100 py-2 fw-semibold"><?= $id ? 'Yadda saxla' : 'Əlavə et'; ?></button>
        </div>
    </div>
</form>
