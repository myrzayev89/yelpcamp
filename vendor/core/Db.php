<?php


namespace core;


use RedBeanPHP\R;

// Verilənlər bazası ilə əlaqə (RedBeanPHP vasitəsilə). Yalnız bir dəfə yaradılır (Singleton)
class Db
{

    // Singleton: bu sinifdən yalnız bir obyekt olur
    use TSingleton;

    // Obyekt yaradılanda bazaya qoşuluruq
    private function __construct()
    {
        // Qoşulma ayarlarını oxuyuruq
        $db = require_once CONFIG . '/db.php';
        // RedBeanPHP-ni bu ayarlarla qururuq
        R::setup($db['dsn'], $db['user'], $db['password']);
        // Qoşulma alınmadısa, səhv veririk
        if (!R::testConnection()) {
            throw new \Exception('Verilənlər bazasına qoşulmaq mümkün olmadı', 500);
        }
        // Bazanın strukturunu avtomatik dəyişməyi qadağan edirik
        R::freeze(true);
        // MySQL-in vaxtını PHP ilə eyniləşdiririk, yoxsa NOW() başqa saat qurşağında yazar
        // (məs. PHP Berlin, MySQL Bakı — time_ago() mənfi fərq alıb həmişə "indicə" deyirdi)
        R::exec('SET time_zone = ?', [date('P')]);
    }
}
