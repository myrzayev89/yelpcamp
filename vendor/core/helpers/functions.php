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

// ---------- Yönləndirmə, bildirişlər, giriş ----------

// Başqa ünvana yönləndirir. $url verilməyibsə — gəldiyi səhifəyə (yoxdursa əsas səhifəyə)
function redirect(string $url = ''): never
{
    if ($url === '') {
        $url = $_SERVER['HTTP_REFERER'] ?? PATH;
    } elseif (!preg_match('#^https?://#', $url)) {
        // Nisbi ünvan: "user/cabinet" → "http://yelpcamp.loc/user/cabinet"
        $url = PATH . ltrim($url, '/');
    }
    header("Location: {$url}");
    exit;
}

// Sorğu POST-dursa true
function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

// Bir dəfəlik bildiriş yazır ($type: success, danger, warning, info) — növbəti səhifədə göstərilir
function flash(string $type, string|array $message): void
{
    foreach ((array) $message as $m) {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $m];
    }
}

// Bildirişləri götürür və sessiyadan silir
function get_flash(): array
{
    $list = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $list;
}

// Formanın köhnə dəyəri (səhv olanda yazılanlar itməsin): old('email')
function old(string $name, string $default = ''): string
{
    return h($_SESSION['old'][$name] ?? $default);
}

// Giriş edən istifadəçi (massiv) və ya null
function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

// Giriş edən istifadəçi admindirsə true
function is_admin(): bool
{
    return (auth_user()['role'] ?? '') === 'admin';
}

// ---------- CSRF qoruması (başqa saytdan saxta forma göndərilməsin) ----------

// Sessiyadakı token (yoxdursa yaradır)
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Formanın içinə qoyulan gizli sahə
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
}

// Formadan gələn token düzgündürmü
function csrf_check(): bool
{
    return hash_equals(csrf_token(), (string) ($_POST['_token'] ?? $_GET['_token'] ?? ''));
}

// Mətndən ünvan üçün slug: "Şahdağ Düşərgəsi" → "sahdag-dusergesi"
function slugify(string $text): string
{
    $map = ['ə' => 'e', 'Ə' => 'e', 'ı' => 'i', 'I' => 'i', 'İ' => 'i', 'ş' => 's', 'Ş' => 's', 'ç' => 'c', 'Ç' => 'c',
            'ğ' => 'g', 'Ğ' => 'g', 'ö' => 'o', 'Ö' => 'o', 'ü' => 'u', 'Ü' => 'u'];
    $text = mb_strtolower(strtr($text, $map));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'kamp';
}
