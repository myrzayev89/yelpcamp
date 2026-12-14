<?php

namespace core;

// Singleton trait-i: sinifdən yalnız bir obyekt yaradılmasını təmin edir
trait TSingleton
{
    // Yaradılmış yeganə obyekt
    private static ?self $instance = null;

    // Konstruktor gizlidir — "new" ilə kənardan obyekt yaratmaq olmur
    private function __construct(){}

    // Obyekti qaytarır; hələ yoxdursa, əvvəlcə yaradır
    public static function getInstance(): static
    {
        return static::$instance ?? static::$instance = new static();
    }
}