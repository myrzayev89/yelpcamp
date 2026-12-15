<?php

namespace app\controllers;

use core\Controller;

// Saytın (admin paneldən başqa) bütün controller-lərinin ana sinfi
class AppController extends Controller
{
    // Giriş etməyibsə — bildiriş verib əsas səhifəyə göndərir və giriş pəncərəsini açır
    protected function requireLogin(): array
    {
        $user = auth_user();
        if (!$user) {
            flash('warning', 'Bu səhifə üçün əvvəlcə daxil olun');
            $_SESSION['open_modal'] = 'loginModal';
            redirect(PATH);
        }
        return $user;
    }

    // POST formasının CSRF tokenini yoxlayır; səhvdirsə geri qaytarır
    protected function requireCsrf(): void
    {
        if (!is_post() || !csrf_check()) {
            flash('danger', 'Səhifənin vaxtı keçib, yenidən cəhd edin');
            redirect();
        }
    }
}
