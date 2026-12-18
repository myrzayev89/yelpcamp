<?php

/**
 * Kampın səhifəsi (ünvan: /campground/{slug})
 * Dəyişənlər MainController::showAction-dan gəlir:
 * @var \RedBeanPHP\OODBBean $campground  kamp
 * @var \RedBeanPHP\OODBBean $author      kampı əlavə edən istifadəçi
 * @var array $reviews    rəylər (username ilə)
 * @var array $rating     ['count' => rəy sayı, 'avg' => orta ulduz]
 * @var array $amenities  imkanlar (Wi-Fi, Tonqal yeri...)
 * @var array|null $user  giriş edən istifadəçi (qonaqdırsa null)
 * @var bool $hasReview   istifadəçi bu kampa artıq rəy yazıbmı
 */
?>
<div class="row g-4">
    <!-- SAĞ PANEL (Əsas Məlumat və Rəylər) -->
    <div class="col-lg-9">
        <!-- Əsas Düşərgə Kartı -->
        <div class="card mb-4 shadow-sm">
            <img src="<?= h($campground->image); ?>"
                class="card-img-top" alt="<?= h($campground->title); ?>" style="max-height: 480px; object-fit: cover" />
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h4 class="card-title mb-0 fw-normal"><?= h($campground->title); ?></h4>
                    <!-- Qiymət: 123.00 → "123 AZN / Gecə" (onluq hissə 0-dırsa göstərilmir) -->
                    <h5 class="mb-0 fw-normal"><?= (float) $campground->price; ?> AZN / Gecə</h5>
                </div>

                <!-- Ulduzlar və Rəy sayı -->
                <div class="d-flex align-items-center small mb-3">
                    <div class="text-warning me-2">
                        <?= stars($rating['avg']); ?>
                    </div>
                    <span class="text-dark"><?= $rating['count']; ?> Rəy</span>
                </div>

                <!-- Təsdiqlənməmiş düşərgə: bu səhifəni yalnız sahibi və admin görür -->
                <?php if ($campground->status === 'pending'): ?>
                    <div class="alert alert-warning small py-2"><i class="bi bi-hourglass-split me-1"></i>Bu düşərgə admin təsdiqini gözləyir — hələ saytda başqalarına görünmür.</div>
                <?php elseif ($campground->status === 'rejected'): ?>
                    <div class="alert alert-secondary small py-2"><i class="bi bi-x-circle me-1"></i>Bu düşərgə admin tərəfindən rədd edilib — saytda görünmür. Düzəliş edib yenidən göndərə bilərsiniz.</div>
                <?php endif; ?>

                <!-- Düşərgənin sahibi öz düşərgəsini buradan redaktə edə bilər -->
                <?php if ($user && (int) $user['id'] === (int) $campground->user_id): ?>
                    <a href="camp/edit?id=<?= (int) $campground->id; ?>" class="btn btn-sm btn-outline-primary mb-3">
                        <i class="bi bi-pencil me-1"></i>Düşərgəmi redaktə et
                    </a>
                <?php endif; ?>

                <!-- Açıqlama (nl2br — mətndəki yeni sətirləri saxlayır) -->
                <p class="card-text text-secondary mb-4">
                    <?= nl2br(h($campground->description)); ?>
                </p>

                <hr class="text-muted">

                <!-- Müəllif məlumatı -->
                <p class="mb-0 small text-muted fst-italic">
                    Əlavə etdi: <a href="#" class="text-decoration-none"><?= h($author->username); ?></a>,
                    <?= date_az($campground->created_at); ?>
                </p>
            </div>
        </div>

        <!-- Rəylər (Reviews) Bölməsi -->
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Rəylər</span>
                <!-- Rəy yaz: giriş edibsə rəy pəncərəsi, etməyibsə giriş pəncərəsi açılır -->
                <?php if ($campground->status !== 'approved'): ?>
                    <span class="small text-muted">Təsdiqdən sonra rəy yazmaq olar</span>
                <?php elseif (!$user): ?>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#loginModal">Rəy yaz</button>
                <?php elseif (!$hasReview): ?>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#reviewModal">Rəy yaz</button>
                <?php else: ?>
                    <span class="small text-muted">Siz bu düşərgəyə rəy yazmısınız</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (!$reviews): ?>
                    <p class="mb-0 small text-muted">Hələ rəy yazılmayıb. İlk rəyi siz yazın!</p>
                <?php endif; ?>

                <?php foreach ($reviews as $i => $review): ?>
                    <?php // Rəylər arasında xətt (birincidən əvvəl yox) 
                    ?>
                    <?php if ($i > 0): ?>
                        <hr class="text-muted" />
                    <?php endif; ?>

                    <div class="py-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <a href="#" class="text-decoration-none fw-semibold small">
                                <i class="bi bi-person-fill text-dark me-1"></i><?= h($review['username']); ?>
                            </a>
                            <div class="d-flex align-items-center small">
                                <div class="text-warning me-2">
                                    <?= stars($review['rating']); ?>
                                </div>
                                <span class="text-muted"><?= time_ago($review['created_at']); ?></span>
                            </div>
                        </div>
                        <?php // Öz rəyi hələ dərc olunmayıbsa — yalnız ona görünən qeyd ?>
                        <?php if ($review['status'] === 'pending'): ?>
                            <span class="badge bg-warning text-dark mb-1">Admin təsdiqini gözləyir — başqaları hələ görmür</span>
                        <?php elseif ($review['status'] === 'rejected'): ?>
                            <span class="badge bg-secondary mb-1">Rədd edilib — yalnız siz görürsünüz</span>
                        <?php endif; ?>
                        <p class="mb-0 small text-secondary">
                            <?= nl2br(h($review['body'])); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- SOL PANEL (Sidebar) -->
    <div class="col-lg-3">
        <h4 class="text-center fw-bold mb-3"><?= h($campground->title); ?></h4>

        <!-- Rezervasiya Aralığı (ay nömrələrindən: 2, 7 → "Fevral - İyul") -->
        <?php if ($campground->season_from && $campground->season_to): ?>
            <div class="card mb-3 shadow-sm border-0">
                <div class="card-header bg-white fw-semibold small py-2">
                    <i class="bi bi-calendar3 me-1"></i> Rezervasiya Aralığı
                </div>
                <div class="card-body py-2 small text-muted">
                    <?= month_name($campground->season_from); ?> - <?= month_name($campground->season_to); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- İmkanlar -->
        <?php if ($amenities): ?>
            <div class="card mb-3 shadow-sm border-0">
                <div class="card-header bg-white fw-semibold small py-2">
                    <i class="bi bi-wifi me-1"></i> İmkanlar
                </div>
                <div class="card-body py-2 small text-muted">
                    <?php foreach ($amenities as $amenity): ?>
                        <div>
                            <i class="bi <?= h($amenity['icon'] ?: 'bi-check2'); ?> me-1"></i>
                            <?= h($amenity['title']); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Əlaqə -->
        <?php if ($campground->phone): ?>
            <div class="card mb-3 shadow-sm border-0">
                <div class="card-header bg-white fw-semibold small py-2">
                    <i class="bi bi-telephone-fill me-1"></i> Əlaqə
                </div>
                <div class="card-body py-2 small text-muted">
                    <!-- tel: — telefonda basanda zəng edir -->
                    <a href="tel:<?= h(preg_replace('/[^0-9+]/', '', $campground->phone)); ?>" class="text-decoration-none text-muted">
                        <?= h($campground->phone); ?>
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Xəritə Kartı (koordinat yoxdursa ünvana görə axtarır) -->
        <?php
        $mapQuery = ($campground->latitude && $campground->longitude)
            ? $campground->latitude . ',' . $campground->longitude
            : $campground->location;
        ?>
        <div class="card shadow-sm overflow-hidden">
            <div class="ratio ratio-1x1">
                <iframe src="https://maps.google.com/maps?q=<?= urlencode($mapQuery); ?>&z=10&output=embed"
                    style="border: 0" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="card-body bg-white py-2 px-3 small text-muted">
                <i class="bi bi-geo-alt-fill text-dark"></i>
                <span><?= h($campground->location); ?></span>
            </div>
        </div>
    </div>
</div>
<?php if ($user && !$hasReview): ?>
    <!-- Rəy yaz pəncərəsi (Review Modal) — rəy admin təsdiqindən sonra dərc olunur -->
    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold" id="reviewModalTitle">Rəy bildir</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Bağla"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="review/add" method="post">
                        <?= csrf_field(); ?>
                        <input type="hidden" name="campground_id" value="<?= (int) $campground->id; ?>">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Qiymətləndirmə (Ulduz)</label>
                            <select name="rating" class="form-select">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?= $i; ?>" <?= old('rating', '5') == $i ? 'selected' : ''; ?>>
                                        <?= str_repeat('⭐', $i); ?> (<?= $i; ?> Ulduz)
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rəyiniz</label>
                            <textarea name="body" class="form-control" rows="4" placeholder="Təcrübənizi bölüşün..."
                                required minlength="10" maxlength="2000"><?= old('body'); ?></textarea>
                        </div>
                        <p class="small text-muted"><i class="bi bi-info-circle me-1"></i>Rəyiniz admin yoxlayandan sonra dərc olunacaq.</p>
                        <button type="submit" class="btn btn-danger w-100 py-2 fw-semibold">Rəyi göndər</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
