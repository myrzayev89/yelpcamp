<?php

namespace app\models;

use core\Model;
use RedBeanPHP\R;

// İstifadəçi: qeydiyyat, giriş, profil, şifrə
class User extends Model
{
    // Qeydiyyat formasının sahələri
    public array $attributes = [
        'username' => '',
        'email' => '',
        'password' => '',
        'password_confirm' => '',
    ];

    public array $rules = [
        'required' => ['username', 'email', 'password'],
        'email' => ['email'],
        'min' => [['username', 3], ['password', 6]],
        'max' => [['username', 50], ['email', 100]],
    ];

    public array $labels = [
        'username' => 'İstifadəçi adı',
        'email' => 'Email',
        'password' => 'Şifrə',
        'password_confirm' => 'Şifrənin təkrarı',
    ];

    // Qeydiyyat üçün əlavə yoxlamalar: ad formatı, şifrə təkrarı, ad/email təkrarsız
    public function validateSignup(): bool
    {
        $this->validate();
        $a = $this->attributes;
        if ($a['username'] !== '' && !preg_match('/^[a-zA-Z0-9_.-]+$/', $a['username'])) {
            $this->addError('username', 'İstifadəçi adında yalnız latın hərfləri, rəqəm və _ . - ola bilər');
        }
        if ($a['password'] !== $a['password_confirm']) {
            $this->addError('password_confirm', 'Şifrələr eyni deyil');
        }
        $this->checkUnique($a['username'], $a['email']);
        return !$this->errors;
    }

    // Ad və email başqasında varmı ($exceptId — profil redaktəsində özünü saymamaq üçün)
    public function checkUnique(string $username, string $email, int $exceptId = 0): void
    {
        if ($username !== '' && R::count('users', 'username = ? AND id <> ?', [$username, $exceptId])) {
            $this->addError('username', 'Bu istifadəçi adı artıq tutulub');
        }
        if ($email !== '' && R::count('users', 'email = ? AND id <> ?', [$email, $exceptId])) {
            $this->addError('email', 'Bu email ilə artıq qeydiyyat var');
        }
    }

    // Yeni istifadəçini bazaya yazır (şifrə heşlənir), ID qaytarır
    public function create(): int
    {
        $user = R::dispense('users');
        $user->username = $this->attributes['username'];
        $user->email = $this->attributes['email'];
        $user->password = password_hash($this->attributes['password'], PASSWORD_DEFAULT);
        $user->role = 'user';
        return (int) R::store($user);
    }

    // Giriş: istifadəçi adı və ya email + şifrə. Düzgündürsə istifadəçini, əks halda null qaytarır
    public function attempt(string $login, string $password): ?array
    {
        $user = R::getRow('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1', [$login, $login]);
        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }
        return $user;
    }

    // Sessiyaya yazılan istifadəçi məlumatı (şifrəsiz)
    public static function toSession(array $user): array
    {
        return [
            'id' => (int) $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    }

    // İstifadəçinin rəyləri (kampın adı və slug-ı ilə), ən yenisi əvvəl
    public function getReviews(int $userId): array
    {
        return R::getAll(
            'SELECT r.*, c.title AS camp_title, c.slug AS camp_slug
             FROM reviews r JOIN campgrounds c ON c.id = r.campground_id
             WHERE r.user_id = ? ORDER BY r.created_at DESC, r.id DESC',
            [$userId]
        );
    }

    // Profili yeniləyir (ad + email). Səhv varsa false
    public function updateProfile(int $id, string $username, string $email): bool
    {
        $this->attributes['username'] = $username;
        $this->attributes['email'] = $email;
        $this->rules = [
            'required' => ['username', 'email'],
            'email' => ['email'],
            'min' => [['username', 3]],
            'max' => [['username', 50], ['email', 100]],
        ];
        $this->validate();
        if ($username !== '' && !preg_match('/^[a-zA-Z0-9_.-]+$/', $username)) {
            $this->addError('username', 'İstifadəçi adında yalnız latın hərfləri, rəqəm və _ . - ola bilər');
        }
        $this->checkUnique($username, $email, $id);
        if ($this->errors) return false;

        R::exec('UPDATE users SET username = ?, email = ? WHERE id = ?', [$username, $email, $id]);
        return true;
    }

    // Şifrəni dəyişir: cari şifrə düzgün olmalıdır, yeni şifrə ≥ 6 simvol və təkrarı eyni
    public function changePassword(int $id, string $current, string $new, string $confirm): bool
    {
        $hash = R::getCell('SELECT password FROM users WHERE id = ?', [$id]);
        if (!$hash || !password_verify($current, $hash)) {
            $this->addError('current', 'Cari şifrə yanlışdır');
        }
        if (mb_strlen($new) < 6) {
            $this->addError('password', 'Yeni şifrə ən azı 6 simvol olmalıdır');
        }
        if ($new !== $confirm) {
            $this->addError('password_confirm', 'Yeni şifrələr eyni deyil');
        }
        if ($this->errors) return false;

        R::exec('UPDATE users SET password = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $id]);
        return true;
    }
}
