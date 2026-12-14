<?php

function debug(mixed $data, $die = false): void
{
    echo '<pre>' . print_r($data, true) . '</pre>';
    if ($die) return; 
}

// Mətni HTML üçün təhlükəsiz edir (<script> və s. işləməsin)
function h($str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

// Ayın nömrəsi → adı (2 → "Fevral")
function month_name($month): string
{
    $months = [1 => 'Yanvar', 'Fevral', 'Mart', 'Aprel', 'May', 'İyun',
               'İyul', 'Avqust', 'Sentyabr', 'Oktyabr', 'Noyabr', 'Dekabr'];
    return $months[(int) $month] ?? '';
}

// Tarixi "16 Avqust 2018" kimi göstərir
function date_az($datetime): string
{
    $t = strtotime((string) $datetime);
    return date('j', $t) . ' ' . month_name(date('n', $t)) . ' ' . date('Y', $t);
}

// Nə qədər vaxt keçib: "5 dəqiqə əvvəl", "1 ay əvvəl"
function time_ago($datetime): string
{
    $diff = time() - strtotime((string) $datetime);
    if ($diff < 60) return 'indicə';
    $units = [
        31536000 => 'il',
        2592000  => 'ay',
        604800   => 'həftə',
        86400    => 'gün',
        3600     => 'saat',
        60       => 'dəqiqə',
    ];
    foreach ($units as $seconds => $name) {
        if ($diff >= $seconds) {
            return floor($diff / $seconds) . " $name əvvəl";
        }
    }
    return '';
}

// Ulduzlar: 3.5 → ★★★⯪☆ (dolu, yarım, boş ikonlar)
function stars($rating): string
{
    $out = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($rating >= $i) {
            $out .= '<i class="bi bi-star-fill"></i>';
        } elseif ($rating >= $i - 0.5) {
            $out .= '<i class="bi bi-star-half"></i>';
        } else {
            $out .= '<i class="bi bi-star"></i>';
        }
    }
    return $out;
}
