<?php

namespace app\models;

use app\models\admin\Campground;
use RedBeanPHP\R;

// İstifadəçinin öz düşərgələri (kabinet): yoxlama, şəkil, yadda saxlama admin modelindən gəlir,
// burada yalnız "bu düşərgə bu istifadəçinindir" şərti əlavə olunur
class Camp extends Campground
{
    // İstifadəçinin düşərgələri + təsdiqlənmiş rəy sayı (kabinetdəki siyahı üçün)
    public function getByUser(int $userId): array
    {
        return R::getAll(
            "SELECT c.id, c.title, c.slug, c.image, c.price, c.location, c.status, c.created_at,
                    (SELECT COUNT(*) FROM reviews r WHERE r.campground_id = c.id AND r.status = 'approved') AS reviews_count
             FROM campgrounds c
             WHERE c.user_id = ?
             ORDER BY c.id DESC",
            [$userId]
        );
    }

    // Düşərgə yalnız sahibinə qaytarılır (başqasınınkıdırsa null — redaktə / silmə olmaz)
    public function findOwned(int $id, int $userId): ?array
    {
        return R::getRow('SELECT * FROM campgrounds WHERE id = ? AND user_id = ?', [$id, $userId]) ?: null;
    }
}
