<?php

namespace app\models\admin;

use core\Model;
use RedBeanPHP\R;

// Admin: istifadəçilərin siyahısı, rolu, silinməsi
class User extends Model
{
    protected function where(string $q): array
    {
        if ($q === '') return ['', []];
        $like = '%' . addcslashes($q, '%_\\') . '%';
        return ['WHERE u.username LIKE ? OR u.email LIKE ?', [$like, $like]];
    }

    public function count(string $q): int
    {
        [$where, $params] = $this->where($q);
        return (int) R::getCell("SELECT COUNT(*) FROM users u {$where}", $params);
    }

    // İstifadəçilər + neçə rəy yazıb
    public function getList(string $q, int $start, int $perPage): array
    {
        [$where, $params] = $this->where($q);
        return R::getAll(
            "SELECT u.id, u.username, u.email, u.role, u.created_at,
                    (SELECT COUNT(*) FROM reviews r WHERE r.user_id = u.id) AS reviews_count,
                    (SELECT COUNT(*) FROM campgrounds c WHERE c.user_id = u.id) AS camps_count
             FROM users u {$where}
             ORDER BY u.id DESC
             LIMIT {$start}, {$perPage}",
            $params
        );
    }

    // user → admin, admin → user
    public function toggleRole(int $id): bool
    {
        return R::exec("UPDATE users SET role = IF(role = 'admin', 'user', 'admin') WHERE id = ?", [$id]) > 0;
    }

    // Silinəndə rəyləri və düşərgələri də silinir (bazada ON DELETE CASCADE)
    public function delete(int $id): void
    {
        R::exec('DELETE FROM users WHERE id = ?', [$id]);
    }
}
