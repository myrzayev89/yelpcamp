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

<body>
    <!-- navbar menyu -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">YelpCamp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/">Əsas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Haqqımızda</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Daxil ol</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Qeydiyyat</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php // Böyük başlıq və axtarış paneli yalnız əsas səhifədə (kampın səhifəsində yox) 
    ?>
    <?php if ($this->route['action'] === 'index'): ?>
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
                <!-- sort -->
                <div class="dropdown">
                    <button class="btn btn-link text-secondary text-decoration-none dropdown-toggle p-0" type="button"
                        id="sortByDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Çeşidləmə
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="sortByDropdown">
                        <li><a class="dropdown-item active" href="#">Ən yenilər</a></li>
                        <li>
                            <a class="dropdown-item" href="#">Qiymət: Ucuzdan bahaya</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">Qiymət: Bahadan ucuza</a>
                        </li>
                        <li><a class="dropdown-item" href="#">Reytinqə görə</a></li>
                    </ul>
                </div>

                <!-- search -->
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buradan axtar...">
                        <button class="btn btn-danger" type="button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </nav>
    <?php endif; ?>