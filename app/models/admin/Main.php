<?php

namespace app\models\admin;

use core\Model;
use RedBeanPHP\R;

// Admin panelin əsas səhifəsi üçün statistika
class Main extends Model
{
    public function getStats(): array
    {
        return [
            'camps' => (int) R::count('campgrounds'),
            'pending_camps' => (int) R::count('campgrounds', "status = 'pending'"),
            'users' => (int) R::count('users'),
            'pending' => (int) R::count('reviews', "status = 'pending'"),
            'approved' => (int) R::count('reviews', "status = 'approved'"),
        ];
    }

    // Ən son gözləyən rəylər
    public function getLatestPending(int $limit): array
    {
        return R::getAll(
            "SELECT r.*, u.username, c.title AS camp_title, c.slug AS camp_slug
             FROM reviews r
             JOIN users u ON u.id = r.user_id
             JOIN campgrounds c ON c.id = r.campground_id
             WHERE r.status = 'pending'
             ORDER BY r.created_at DESC, r.id DESC
             LIMIT {$limit}"
        );
    }
}
