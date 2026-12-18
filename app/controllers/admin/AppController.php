<?php

namespace app\controllers\admin;

use core\App;
use core\Controller;
use core\Db;
use core\Pagination;
use RedBeanPHP\R;

// Admin panelin bütün controller-lərinin ana sinfi: yalnız admin daxil ola bilər
class AppController extends Controller
{
    // Admin panelin öz şablonu (app/views/layouts/admin.php)
    /** @var false|string */
    public $layout = 'admin';

    public function __construct($route = [])
    {
        parent::__construct($route);

        // Admin deyilsə — sayta qaytarırıq (giriş etməyibsə giriş pəncərəsini açırıq)
        if (!is_admin()) {
            if (!auth_user()) {
                flash('warning', 'Admin panel üçün daxil olun');
                $_SESSION['open_modal'] = 'loginModal';
            } else {
                flash('danger', 'Admin panelə yalnız admin daxil ola bilər');
            }
            redirect(PATH);
        }

        // Menyudakı "Rəylər" yanında gözləyən rəylərin sayı
        Db::getInstance();
        App::$app->setProperty('pending_reviews', (int) R::count('reviews', "status = 'pending'"));
        // "Düşərgələr" yanında təsdiq gözləyən düşərgələrin sayı
        App::$app->setProperty('pending_camps', (int) R::count('campgrounds', "status = 'pending'"));
    }

    // POST + CSRF yoxlaması (silmə, təsdiq kimi dəyişikliklər yalnız formadan)
    protected function requireCsrf(): void
    {
        if (!is_post() || !csrf_check()) {
            flash('danger', 'Səhifənin vaxtı keçib, yenidən cəhd edin');
            redirect();
        }
    }

    // Admin cədvəlləri üçün səhifələmə (params: admin_pagination, standart 10)
    protected function pagination(int $total): Pagination
    {
        $perPage = (int) (App::$app->getProperty('admin_pagination') ?: 10);
        return new Pagination($total, $perPage, (int) ($_GET['page'] ?? 1));
    }
}
