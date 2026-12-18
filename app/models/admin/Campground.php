<?php

namespace app\models\admin;

use core\Model;
use RedBeanPHP\R;

// Admin: düşərgələrin əlavəsi, redaktəsi, silinməsi
class Campground extends Model
{
    // Formanın sahələri
    public array $attributes = [
        'title' => '',
        'slug' => '',
        'price' => '',
        'image' => '',
        'description' => '',
        'location' => '',
        'latitude' => '',
        'longitude' => '',
        'season_from' => '',
        'season_to' => '',
        'phone' => '',
    ];

    public array $rules = [
        'required' => ['title', 'price', 'description', 'location'],
        'numeric' => ['price', 'latitude', 'longitude'],
        'max' => [['title', 150], ['slug', 150], ['location', 255], ['phone', 30], ['image', 255]],
    ];

    public array $labels = [
        'title' => 'Ad',
        'slug' => 'Slug',
        'price' => 'Qiymət',
        'image' => 'Şəkil',
        'description' => 'Açıqlama',
        'location' => 'Yer',
        'latitude' => 'En dairəsi',
        'longitude' => 'Uzunluq dairəsi',
        'phone' => 'Telefon',
    ];

    // Yüklənən şəkil: icazəli növlər və ən böyük ölçü (2 MB)
    protected const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    protected const IMAGE_MAX = 2 * 1024 * 1024;

    // Düşərgənin statusu → [ad, nişan rəngi] (rəylərdəki kimi)
    public const STATUSES = [
        'pending' => ['Təsdiq gözləyir', 'bg-warning text-dark'],
        'approved' => ['Dərc olunub', 'bg-success'],
        'rejected' => ['Rədd edilib', 'bg-secondary'],
    ];

    // Axtarış (ad / yer), istəyə görə istifadəçi (?user_id=3) və status (?status=pending) filtri
    protected function where(string $q, int $userId = 0, string $status = ''): array
    {
        $conds = [];
        $params = [];
        if (isset(self::STATUSES[$status])) {
            $conds[] = 'c.status = ?';
            $params[] = $status;
        }
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $conds[] = '(c.title LIKE ? OR c.location LIKE ?)';
            array_push($params, $like, $like);
        }
        if ($userId) {
            $conds[] = 'c.user_id = ?';
            $params[] = $userId;
        }
        return [$conds ? 'WHERE ' . implode(' AND ', $conds) : '', $params];
    }

    public function count(string $q, int $userId = 0, string $status = ''): int
    {
        [$where, $params] = $this->where($q, $userId, $status);
        return (int) R::getCell("SELECT COUNT(*) FROM campgrounds c {$where}", $params);
    }

    // Statuslar üzrə say (siyahının üstündəki tablar üçün): ['pending' => 2, ...]
    public function countByStatus(): array
    {
        $counts = array_fill_keys(array_keys(self::STATUSES), 0);
        foreach (R::getAll('SELECT status, COUNT(*) AS cnt FROM campgrounds GROUP BY status') as $row) {
            $counts[$row['status']] = (int) $row['cnt'];
        }
        return $counts;
    }

    // Təsdiq / rədd: düşərgə tapılıbsa true
    public function setStatus(int $id, string $status): bool
    {
        if (!isset(self::STATUSES[$status]) || !$this->find($id)) {
            return false;
        }
        R::exec('UPDATE campgrounds SET status = ? WHERE id = ?', [$status, $id]);
        return true;
    }

    // Siyahı: müəllif, status, rəy sayı (hamısı və gözləyən)
    public function getList(string $q, int $start, int $perPage, int $userId = 0, string $status = ''): array
    {
        [$where, $params] = $this->where($q, $userId, $status);
        return R::getAll(
            "SELECT c.id, c.title, c.slug, c.image, c.price, c.location, c.status, c.created_at, u.username,
                    (SELECT COUNT(*) FROM reviews r WHERE r.campground_id = c.id AND r.status = 'approved') AS reviews_count,
                    (SELECT COUNT(*) FROM reviews r WHERE r.campground_id = c.id AND r.status = 'pending') AS pending_count
             FROM campgrounds c
             LEFT JOIN users u ON u.id = c.user_id
             {$where}
             ORDER BY c.id DESC
             LIMIT {$start}, {$perPage}",
            $params
        );
    }

    public function find(int $id): ?array
    {
        return R::getRow('SELECT * FROM campgrounds WHERE id = ?', [$id]) ?: null;
    }

    // Formadakı "Sahibi" seçimi üçün bütün istifadəçilər
    public function getUsers(): array
    {
        return R::getAll('SELECT id, username, role FROM users ORDER BY username');
    }

    // Seçilmiş istifadəçi bazada varmı (formadan saxta ID gəlməsin)
    public function findUser(int $id): ?array
    {
        return $id ? (R::getRow('SELECT id, username FROM users WHERE id = ?', [$id]) ?: null) : null;
    }

    public function getAllAmenities(): array
    {
        return R::getAll('SELECT * FROM amenities ORDER BY title');
    }

    // Kampın seçilmiş imkanlarının ID-ləri
    public function getAmenityIds(int $campId): array
    {
        return array_map('intval', R::getCol('SELECT amenity_id FROM amenity_campground WHERE campground_id = ?', [$campId]));
    }

    // Forma yoxlaması: əsas qaydalar + qiymət ≥ 0, mövsüm ayları 1–12, slug təkrarsız
    public function validateForm(int $exceptId = 0): bool
    {
        $a = &$this->attributes;
        $this->validate();

        if ($a['price'] !== '' && is_numeric($a['price']) && $a['price'] < 0) {
            $this->addError('price', 'Qiymət mənfi ola bilməz');
        }
        foreach (['season_from', 'season_to'] as $m) {
            if ($a[$m] !== '' && ((int) $a[$m] < 1 || (int) $a[$m] > 12)) {
                $this->addError($m, 'Mövsüm ayı 1–12 arası olmalıdır');
            }
        }
        if (($a['season_from'] === '') !== ($a['season_to'] === '')) {
            $this->addError('season_from', 'Rezervasiya aralığının hər iki ayını seçin (və ya heç birini)');
        }

        // Slug boşdursa addan düzəldilir: "Şahdağ Düşərgəsi" → "sahdag-dusergesi"
        $a['slug'] = slugify($a['slug'] !== '' ? $a['slug'] : $a['title']);
        if (R::count('campgrounds', 'slug = ? AND id <> ?', [$a['slug'], $exceptId])) {
            $this->addError('slug', "\"{$a['slug']}\" slug-ı artıq başqa düşərgədə var");
        }
        return !$this->errors;
    }

    // Şəkil: fayl yüklənibsə public/uploads-a yazılır, yoxsa formadakı URL qalır.
    // Əvvəlki yüklənmiş şəkil dəyişəndə köhnə fayl silinir
    public function handleImage(?array $file, string $oldImage = ''): bool
    {
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > self::IMAGE_MAX) {
                $this->addError('image', 'Şəkil yüklənmədi (ən çox 2 MB)');
                return false;
            }
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (!isset(self::IMAGE_TYPES[$mime])) {
                $this->addError('image', 'Yalnız JPG, PNG və ya WEBP şəkil yükləmək olar');
                return false;
            }
            $name = 'uploads/' . bin2hex(random_bytes(8)) . '.' . self::IMAGE_TYPES[$mime];
            if (!move_uploaded_file($file['tmp_name'], WWW . '/' . $name)) {
                $this->addError('image', 'Şəkli yadda saxlamaq olmadı');
                return false;
            }
            $this->attributes['image'] = $name;
        }

        $image = $this->attributes['image'];
        if ($image === '') {
            $this->addError('image', 'Şəkil yükləyin və ya şəklin ünvanını yazın');
            return false;
        }
        if (strpos($image, 'uploads/') !== 0 && !filter_var($image, FILTER_VALIDATE_URL)) {
            $this->addError('image', 'Şəklin ünvanı düzgün deyil (http://... olmalıdır)');
            return false;
        }
        if ($oldImage !== $image) {
            $this->removeUploaded($oldImage);
        }
        return true;
    }

    // Yalnız bizim yüklədiyimiz faylı silirik (kənar URL-lərə toxunmuruq)
    protected function removeUploaded(string $image): void
    {
        if (preg_match('#^uploads/[a-f0-9]+\.(jpg|png|webp)$#', $image) && is_file(WWW . '/' . $image)) {
            unlink(WWW . '/' . $image);
        }
    }

    // Yeni ($id = 0) və ya mövcud düşərgəni yadda saxlayır + imkanlarını yeniləyir. ID qaytarır
    // $status: yeni düşərgədə həmişə yazılır (standart — admin əlavə edirsə dərhal dərc olunur);
    // redaktədə null — status dəyişmir, verilsə (məs. istifadəçi dəyişdirdi → 'pending') yenilənir
    public function save(int $id, int $userId, array $amenityIds, ?string $status = null): int
    {
        if ($status !== null && !isset(self::STATUSES[$status])) {
            throw new \InvalidArgumentException("Naməlum status: {$status}");
        }
        $a = $this->attributes;
        // Boş sahələr bazaya NULL kimi gedir
        $nullable = fn($v) => $v === '' ? null : $v;
        $data = [
            $a['title'], $a['slug'], $a['image'], round((float) $a['price'], 2), $a['description'], $a['location'],
            $nullable($a['latitude']), $nullable($a['longitude']),
            $nullable($a['season_from']), $nullable($a['season_to']), $nullable($a['phone']),
        ];

        R::begin();
        try {
            if ($id) {
                R::exec(
                    'UPDATE campgrounds SET title = ?, slug = ?, image = ?, price = ?, description = ?, location = ?,
                            latitude = ?, longitude = ?, season_from = ?, season_to = ?, phone = ?, user_id = ? WHERE id = ?',
                    [...$data, $userId, $id]
                );
                if ($status !== null) {
                    R::exec('UPDATE campgrounds SET status = ? WHERE id = ?', [$status, $id]);
                }
            } else {
                R::exec(
                    'INSERT INTO campgrounds (title, slug, image, price, description, location, latitude, longitude,
                            season_from, season_to, phone, user_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [...$data, $userId, $status ?? 'approved']
                );
                $id = (int) R::getInsertID();
            }

            // İmkanlar: köhnələri silib seçilənləri yazırıq (yalnız mövcud imkanlar)
            R::exec('DELETE FROM amenity_campground WHERE campground_id = ?', [$id]);
            $valid = array_intersect($amenityIds, array_map('intval', R::getCol('SELECT id FROM amenities')));
            foreach (array_unique($valid) as $amenityId) {
                R::exec('INSERT INTO amenity_campground (amenity_id, campground_id) VALUES (?, ?)', [$amenityId, $id]);
            }
            R::commit();
        } catch (\Throwable $e) {
            R::rollback();
            throw $e;
        }
        return $id;
    }

    // Düşərgəni silir: imkan bağlantıları, rəylər (CASCADE) və yüklənmiş şəkil
    public function delete(int $id): void
    {
        $row = $this->find($id);
        if (!$row) return;
        R::exec('DELETE FROM amenity_campground WHERE campground_id = ?', [$id]);
        R::exec('DELETE FROM campgrounds WHERE id = ?', [$id]);
        $this->removeUploaded($row['image']);
    }
}
