<?php

// Saytın giriş nöqtəsi: bütün sorğular bu fayldan başlayır

// PHP versiyası 7.4-dən aşağıdırsa, işi dayandırırıq

use core\App;

if (PHP_VERSION_ID < 70400) {
    die('PHP versiyası 7.4 və ya daha yüksək olmalıdır');
}

// Əsas sabitləri (qovluq yolları və s.) və autoload-u qoşuruq
require_once dirname(__DIR__) . '/config/init.php';
// Köməkçi funksiyaları (debug, h) qoşuruq
require_once HELPERS . '/functions.php';
// Marşrutları (hansı ünvan hansı controller-ə gedir) qoşuruq
require_once CONFIG . '/routes.php';

// Tətbiqi işə salırıq
new App();
