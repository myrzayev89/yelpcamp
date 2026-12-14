<?php

// Səhvlərin göstərilmə rejimi: 1 — inkişaf (səhvlər ətraflı görünür), 0 — işlək sayt
define("DEBUG", true);
// Layihənin kök qovluğu
define("ROOT", dirname(__DIR__));
// İctimai qovluq (brauzerin gördüyü fayllar burdadır)
define("WWW", ROOT . '/public');
// Tətbiqin qovluğu (controller, model, view)
define("APP", ROOT . '/app');
// Framework-ün nüvəsinin qovluğu
define("CORE", ROOT . '/vendor/core');
// Köməkçi funksiyaların qovluğu
define("HELPERS", ROOT . '/vendor/core/helpers');
// Keş faylları üçün qovluq
define("CACHE", ROOT . '/tmp/cache');
// Log (jurnal) faylları üçün qovluq
define("LOGS", ROOT . '/tmp/logs');
// Ayar fayllarının qovluğu
define("CONFIG", ROOT . '/config');
// Standart şablonun (layout) adı
define("LAYOUT", 'camp');
// Saytın ünvanı
define("PATH", 'http://yelpcamp.loc/');
// Admin panelin ünvanı
define("ADMIN", 'http://yelpcamp.loc/admin');
// Şəkli olmayan mallar üçün standart şəkil
define("NO_IMAGE", 'uploads/no_image.jpg');

// Composer-in autoload-u: sinifləri avtomatik yükləyir
require_once ROOT . '/vendor/autoload.php';