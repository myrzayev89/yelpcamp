<?php

namespace core;

// Bütün modellərin ana sinfi
abstract class Model
{

    // Formadan gələn məlumatlar
    public array $attributes = [];
    // Yoxlama (validasiya) zamanı tapılan səhvlər
    public array $errors = [];
    // Yoxlama qaydaları
    public array $rules = [];
    // Sahələrin adları (səhv mesajlarında göstərmək üçün)
    public array $labels = [];

    // Model yaradılanda bazaya qoşuluruq
    public function __construct()
    {
        Db::getInstance();
    }

}