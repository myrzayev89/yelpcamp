<?php
// Cari istifadəçi (giriş edibsə) və əsas səhifədə olub-olmadığımız
$authUser = auth_user();
$isHome = $this->route['controller'] === 'Main' && $this->route['action'] === 'index';

// Çeşidləmə variantları (açar ünvanda ?sort= kimi gedir)
$sorts = [
    'new' => 'Ən yenilər',
    'price_asc' => 'Qiymət: Ucuzdan bahaya',
    'price_desc' => 'Qiymət: Bahadan ucuza',
    'rating' => 'Reytinqə görə',
];
$currentSort = isset($sorts[$_GET['sort'] ?? '']) ? $_GET['sort'] : 'new';
$currentQ = trim((string) ($_GET['q'] ?? ''));
?>
<!doctype html>
<html lang="az">

<head>
    <base href="<?= PATH; ?>">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?= $this->getMeta(); ?>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="assets/css/main.css" />
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- navbar menyu -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= PATH; ?>">YelpCamp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $isHome ? 'active' : ''; ?>" href="<?= PATH; ?>">Əsas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $this->route['action'] === 'about' ? 'active' : ''; ?>" href="about">Haqqımızda</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <?php if ($authUser): ?>
                        <!-- Giriş edib: ad + menyu -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i><?= h($authUser['username']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="user/cabinet"><i class="bi bi-person me-2"></i>Kabinetim</a></li>
                                <?php if (is_admin()): ?>
                                    <li><a class="dropdown-item" href="admin"><i class="bi bi-speedometer2 me-2"></i>Admin panel</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="user/logout"><i class="bi bi-box-arrow-right me-2"></i>Çıxış</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Qonaq: giriş və qeydiyyat modal pəncərələri (footer.php-dədir) -->
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Daxil ol</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#signupModal">Qeydiyyat</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php // Böyük başlıq və axtarış paneli yalnız əsas səhifədə ?>
    <?php if ($isHome): ?>
        <!-- header img -->
        <header class="hero-header d-flex flex-column justify-content-center align-items-center text-center text-white">
            <div class="container">
                <h1 class="fw-bold">YelpCamp-a Xoş Gəlmisiniz!</h1>
                <p class="fs-5 fw-normal">Bütün dünyadan olan düşərgələrə baxın</p>
            </div>
        </header>

        <!-- navbar sort & search -->
        <nav class="navbar bg-white border-bottom shadow-sm">
            <div class="container">
                <!-- sort: axtarış sözü (q) linkdə qalır, səhifə 1-ə qayıdır -->
                <div class="dropdown">
                    <button class="btn btn-link text-secondary text-decoration-none dropdown-toggle p-0" type="button"
                        id="sortByDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Çeşidləmə: <?= $sorts[$currentSort]; ?>
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="sortByDropdown">
                        <?php foreach ($sorts as $key => $title): ?>
                            <li>
                                <a class="dropdown-item <?= $key === $currentSort ? 'active' : ''; ?>"
                                    href="<?= h('?' . http_build_query(array_filter(['q' => $currentQ, 'sort' => $key === 'new' ? '' : $key]))); ?>">
                                    <?= $title; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- search: GET forması — ünvan ?q=...&sort=... olur -->
                <form action="<?= PATH; ?>" method="get">
                    <?php if ($currentSort !== 'new'): ?>
                        <input type="hidden" name="sort" value="<?= h($currentSort); ?>">
                    <?php endif; ?>
                    <div class="input-group">
                        <input type="search" name="q" class="form-control" placeholder="Buradan axtar..." value="<?= h($currentQ); ?>">
                        <button class="btn btn-danger" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </nav>
    <?php endif; ?>

    <!-- Bildirişlər (uğurlu / səhv mesajları) -->
    <?php $flashes = get_flash(); ?>
    <?php if ($flashes): ?>
        <div class="container mt-3">
            <?php foreach ($flashes as $flash): ?>
                <div class="alert alert-<?= h($flash['type']); ?> alert-dismissible fade show mb-2" role="alert">
                    <?= h($flash['message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Bağla"></button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
