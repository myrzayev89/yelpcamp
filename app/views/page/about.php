<?php

/**
 * Haqqımızda (ünvan: /about)
 * @var array $stats  ['camps' => kamp sayı, 'users' => istifadəçi sayı, 'reviews' => rəy sayı]
 */
?>
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4 p-md-5">
                <h2 class="fw-bold mb-3">Haqqımızda</h2>
                <p class="text-secondary">
                    <strong>YelpCamp</strong> — Azərbaycanda və dünyada düşərgə (kamp) yerləri tapmaq, onlar haqqında
                    başqalarının fikrini öyrənmək və öz təcrübəni bölüşmək üçün platformadır.
                </p>
                <p class="text-secondary">
                    Hər düşərgənin səhifəsində qiyməti, rezervasiya aralığı, imkanları (Wi-Fi, tonqal yeri, su),
                    əlaqə nömrəsi və xəritədəki yeri var. Qeydiyyatdan keçən istifadəçilər rəy yaza bilər —
                    rəylər saytın keyfiyyətli qalması üçün admin tərəfindən yoxlanandan sonra dərc olunur.
                </p>

                <!-- Rəqəmlərlə -->
                <div class="row text-center g-3 my-4">
                    <div class="col-4">
                        <div class="fs-2 fw-bold text-danger"><?= $stats['camps']; ?></div>
                        <div class="small text-muted">Düşərgə</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-2 fw-bold text-danger"><?= $stats['users']; ?></div>
                        <div class="small text-muted">İstifadəçi</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-2 fw-bold text-danger"><?= $stats['reviews']; ?></div>
                        <div class="small text-muted">Rəy</div>
                    </div>
                </div>

                <h5 class="fw-bold mt-4">Necə işləyir?</h5>
                <ol class="text-secondary">
                    <li>Əsas səhifədə düşərgələri axtarın və qiymətə / reytinqə görə çeşidləyin.</li>
                    <li>Bəyəndiyiniz düşərgənin səhifəsində ətraflı məlumata baxın.</li>
                    <li>Qeydiyyatdan keçin və öz rəyinizi yazın — admin təsdiqindən sonra hamı görəcək.</li>
                </ol>

                <h5 class="fw-bold mt-4">Əlaqə</h5>
                <p class="text-secondary mb-0">
                    <i class="bi bi-envelope me-1"></i>
                    <a href="mailto:<?= h(\core\App::$app->getProperty('site_email')); ?>" class="text-decoration-none">
                        <?= h(\core\App::$app->getProperty('site_email')); ?>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
