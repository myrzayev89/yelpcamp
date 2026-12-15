<?php

namespace app\models\admin;

use core\Model;
use RedBeanPHP\R;

// Admin: rəylərin siyahısı və statusunun dəyişməsi
class Review extends Model
{
    // Status → ad
    public const STATUSES = [
        'pending' => 'Gözləyir',
        'approved' => 'Dərc olunub',
        'rejected' => 'Rədd edilib',
    ];

    // Statusa görə WHERE ("all" — hamısı)
    protected function where(string $status): array
    {
        return $status === 'all' ? ['', []] : ['WHERE r.status = ?', [$status]];
    }

    public function count(string $status): int
    {
        [$where, $params] = $this->where($status);
        return (int) R::getCell("SELECT COUNT(*) FROM reviews r {$where}", $params);
    }

    // Hər statusda neçə rəy var (süzgəc düymələri üçün)
    public function countByStatus(): array
    {
        $rows = R::getAssoc('SELECT status, COUNT(*) FROM reviews GROUP BY status');
        $counts = ['all' => array_sum($rows)];
        foreach (self::STATUSES as $key => $title) {
            $counts[$key] = (int) ($rows[$key] ?? 0);
        }
        return $counts;
    }

    public function getList(string $status, int $start, int $perPage): array
    {
        [$where, $params] = $this->where($status);
        return R::getAll(
            "SELECT r.*, u.username, c.title AS camp_title, c.slug AS camp_slug
             FROM reviews r
             JOIN users u ON u.id = r.user_id
             JOIN campgrounds c ON c.id = r.campground_id
             {$where}
             ORDER BY r.created_at DESC, r.id DESC
             LIMIT {$start}, {$perPage}",
            $params
        );
    }

    // Statusu dəyişir; rəy tapılmasa false
    public function setStatus(int $id, string $status): bool
    {
        if (!isset(self::STATUSES[$status]) || !R::count('reviews', 'id = ?', [$id])) {
            return false;
        }
        R::exec('UPDATE reviews SET status = ? WHERE id = ?', [$status, $id]);
        return true;
    }

    public function delete(int $id): void
    {
        R::exec('DELETE FROM reviews WHERE id = ?', [$id]);
    }
}
