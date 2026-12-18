<?php
// Admin panelin şablonu: solda menyu, sağda səhifənin məzmunu
$controller = $this->route['controller'];
$pendingReviews = (int) \core\App::$app->getProperty('pending_reviews');
$pendingCamps = (int) \core\App::$app->getProperty('pending_camps');
// Menyuda sarı nişan: təsdiq gözləyənlərin sayı
$pendingBadges = [
    'Review' => [$pendingReviews],
    'Campground' => [$pendingCamps],
];

// Menyu: controller adı => [ünvan, ikon, ad]
$menu = [
    'Main' => ['admin', 'bi-speedometer2', 'Panel'],
    'Review' => ['admin/review', 'bi-chat-left-text', 'Rəylər'],
    'Campground' => ['admin/campground', 'bi-tree', 'Düşərgələr'],
    'User' => ['admin/user', 'bi-people', 'İstifadəçilər'],
];
?>
<!doctype html>
<html lang="az">

<head>
    <base href="<?= PATH; ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= $this->getMeta(); ?>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>

<body class="bg-light">
    <!-- Üst panel -->
    <nav class="navbar navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <button class="btn btn-outline-light btn-sm d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-label="Menyu">
                <i class="bi bi-list"></i>
            </button>
            <a class="navbar-brand fw-bold" href="admin">YelpCamp <span class="badge bg-danger">Admin</span></a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="<?= PATH; ?>" class="text-white-50 text-decoration-none small" target="_blank"><i class="bi bi-box-arrow-up-right me-1"></i>Sayta bax</a>
                <span class="text-white small"><i class="bi bi-person-circle me-1"></i><?= h(auth_user()['username']); ?></span>
                <a href="user/logout" class="btn btn-outline-light btn-sm">Çıxış</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sol menyu (kiçik ekranda yan pəncərə) -->
            <div class="col-lg-2 p-0">
                <div class="offcanvas-lg offcanvas-start bg-white border-end admin-sidebar" tabindex="-1" id="adminSidebar">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title">Menyu</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Bağla"></button>
                    </div>
                    <div class="offcanvas-body p-0">
                        <ul class="nav flex-column w-100 py-2">
                            <?php foreach ($menu as $name => [$url, $icon, $title]): ?>
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center px-3 py-2 <?= $controller === $name ? 'active' : 'text-dark'; ?>" href="<?= $url; ?>">
                                        <i class="bi <?= $icon; ?> me-2"></i><?= $title; ?>
                                        <?php if (!empty($pendingBadges[$name][0])): ?>
                                            <span class="badge bg-warning text-dark ms-auto" title="Təsdiq gözləyən"><?= $pendingBadges[$name][0]; ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Məzmun -->
            <main class="col-lg-10 p-4">
                <?php foreach (get_flash() as $flash): ?>
                    <div class="alert alert-<?= h($flash['type']); ?> alert-dismissible fade show" role="alert">
                        <?= h($flash['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Bağla"></button>
                    </div>
                <?php endforeach; ?>

                <?= $this->content; ?>
            </main>
        </div>
    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
