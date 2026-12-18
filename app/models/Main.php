<?php

namespace app\models;

use core\Model;
use RedBeanPHP\R;

// Əsas səhifənin və kamp səhifəsinin modeli: bazadan məlumat oxuyur
class Main extends Model
{
    // Çeşidləmə variantı → SQL ORDER BY (istifadəçidən gələn mətni birbaşa SQL-ə qoymuruq)
    public const SORTS = [
        'new' => 'c.created_at DESC, c.id DESC',
        'price_asc' => 'c.price ASC, c.id DESC',
        'price_desc' => 'c.price DESC, c.id DESC',
        'rating' => 'rating_avg DESC, rating_count DESC, c.id DESC',
    ];

    // Axtarış şərti: yalnız admin təsdiqləmiş düşərgələr + ad, yer və ya açıqlamada söz varsa.
    // [SQL, parametrlər] qaytarır
    protected function searchWhere(string $q): array
    {
        if ($q === '') {
            return ["WHERE c.status = 'approved'", []];
        }
        $like = '%' . addcslashes($q, '%_\\') . '%';
        return [
            "WHERE c.status = 'approved' AND (c.title LIKE ? OR c.location LIKE ? OR c.description LIKE ?)",
            [$like, $like, $like],
        ];
    }

    // Axtarışa uyğun kampların sayı (səhifələmə üçün)
    public function countCampgrounds(string $q = ''): int
    {
        [$where, $params] = $this->searchWhere($q);
        return (int) R::getCell("SELECT COUNT(*) FROM campgrounds c {$where}", $params);
    }

    // Bir səhifənin kampları: axtarış + çeşidləmə + LIMIT. Hər kampda rəy sayı və orta ulduz
    // (yalnız admin təsdiqləmiş rəylər sayılır)
    public function getCampgrounds(string $q, string $sort, int $start, int $perPage): array
    {
        [$where, $params] = $this->searchWhere($q);
        $order = self::SORTS[$sort] ?? self::SORTS['new'];
        return R::getAll(
            "SELECT c.*,
                    COALESCE(r.cnt, 0) AS rating_count,
                    COALESCE(r.avg, 0) AS rating_avg
             FROM campgrounds c
             LEFT JOIN (
                 SELECT campground_id, COUNT(*) AS cnt, AVG(rating) AS avg
                 FROM reviews WHERE status = 'approved'
                 GROUP BY campground_id
             ) r ON r.campground_id = c.id
             {$where}
             ORDER BY {$order}
             LIMIT {$start}, {$perPage}",
            $params
        );
    }

    // Kampı slug-a görə tapır (məs. "goytepe-mesesi"); tapılmasa null
    public function getCampgroundBySlug(string $slug)
    {
        return R::findOne('campgrounds', 'slug = ?', [$slug]);
    }

    // Kampı kim əlavə edib (users cədvəlindən)
    public function getAuthor(int $userId)
    {
        return R::load('users', $userId);
    }

    // Kampın dərc olunmuş rəyləri + rəyi yazanın adı, ən yenisi yuxarıda.
    // $userId verilsə, həmin istifadəçinin öz (hələ təsdiqlənməmiş) rəyi də göstərilir
    public function getReviews(int $campgroundId, int $userId = 0): array
    {
        return R::getAll(
            "SELECT r.*, u.username
             FROM reviews r
             JOIN users u ON u.id = r.user_id
             WHERE r.campground_id = ? AND (r.status = 'approved' OR r.user_id = ?)
             ORDER BY r.created_at DESC, r.id DESC",
            [$campgroundId, $userId]
        );
    }

    // Rəy sayı və orta ulduz — yalnız dərc olunmuş rəylər (rəy yoxdursa 0)
    public function getRating(int $campgroundId): array
    {
        $row = R::getRow(
            "SELECT COUNT(*) AS cnt, COALESCE(AVG(rating), 0) AS avg
             FROM reviews WHERE campground_id = ? AND status = 'approved'",
            [$campgroundId]
        );
        return ['count' => (int) $row['cnt'], 'avg' => (float) $row['avg']];
    }

    // İstifadəçi bu kampa artıq rəy yazıbmı (bir istifadəçi — bir rəy)
    public function hasReview(int $campgroundId, int $userId): bool
    {
        return (bool) R::count('reviews', 'campground_id = ? AND user_id = ?', [$campgroundId, $userId]);
    }

    // Kampın imkanları (Wi-Fi, Tonqal yeri...) — əlaqə cədvəli vasitəsilə
    public function getAmenities(int $campgroundId): array
    {
        return R::getAll(
            'SELECT a.*
             FROM amenities a
             JOIN amenity_campground ac ON ac.amenity_id = a.id
             WHERE ac.campground_id = ?
             ORDER BY a.title',
            [$campgroundId]
        );
    }
}
