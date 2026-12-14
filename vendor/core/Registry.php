<?php

namespace core;

// Parametrlər anbarı: saytın ümumi dəyərlərini (sayt adı, email və s.) saxlayır
class Registry
{
    // Singleton: bu sinifdən yalnız bir obyekt olur
    use TSingleton;

    // Parametrlərin siyahısı (ad => dəyər)
    protected static array $properties = [];

    // Parametr yazır
    public function setProperty($name, $value)
    {
        self::$properties[$name] = $value;
    }

    // Parametri adına görə qaytarır (yoxdursa null)
    public function getProperty($name)
    {
        return self::$properties[$name] ?? null;
    }

    // Bütün parametrləri qaytarır
    public function getProperties(): array
    {
        return self::$properties;
    }
}