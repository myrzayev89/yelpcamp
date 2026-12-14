<?php

namespace app\models;

use core\Model;
use RedBeanPHP\R;

// Əsas səhifənin modeli: bazadan məlumat oxuyur
class Main extends Model
{
    // "campgrounds" cədvəlinin bütün sətirlərini qaytarır
    public function get_campgrounds(): array
    {
        return R::findAll('campgrounds');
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

    // Kampın rəyləri + rəyi yazanın adı, ən yenisi yuxarıda
    public function getReviews(int $campgroundId): array
    {
        return R::getAll(
            'SELECT r.*, u.username
             FROM reviews r
             JOIN users u ON u.id = r.user_id
             WHERE r.campground_id = ?
             ORDER BY r.created_at DESC, r.id DESC',
            [$campgroundId]
        );
    }

    // Rəy sayı və orta ulduz (rəy yoxdursa 0)
    public function getRating(int $campgroundId): array
    {
        $row = R::getRow(
            'SELECT COUNT(*) AS cnt, COALESCE(AVG(rating), 0) AS avg FROM reviews WHERE campground_id = ?',
            [$campgroundId]
        );
        return ['count' => (int) $row['cnt'], 'avg' => (float) $row['avg']];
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
