<?php

namespace app\controllers;

use app\models\Main;
use core\App;
use core\Pagination;

// Saytın əsas səhifəsinin controller-i

/** @property Main $model */
class MainController extends AppController
{
    // Əsas səhifə (ünvan: /?q=meşə&sort=price_asc&page=2)
    public function indexAction()
    {
        // Ünvandakı parametrlər: axtarış sözü, çeşidləmə, səhifə
        $q = trim((string) ($_GET['q'] ?? ''));
        $sort = (string) ($_GET['sort'] ?? 'new');
        if (!isset(Main::SORTS[$sort])) {
            $sort = 'new';
        }
        $page = (int) ($_GET['page'] ?? 1);

        // Bir səhifədə neçə kamp — config/params.php-dəki "pagination" (standart 3)
        $perPage = (int) (App::$app->getProperty('pagination') ?: 3);
        $total = $this->model->countCampgrounds($q);
        $pagination = new Pagination($total, $perPage, $page);

        $campgrounds = $this->model->getCampgrounds($q, $sort, $pagination->getStart(), $perPage);

        $this->setMeta('YelpCamp :: Düşərgələr');
        $this->set(compact('campgrounds', 'pagination', 'total', 'q'));
    }

    // Kampın səhifəsi (ünvan: /campground/goytepe-mesesi)
    public function showAction()
    {
        // Slug marşrutdan gəlir (routes.php: (?P<slug>...))
        $slug = $this->route['slug'];
        $campground = $this->model->getCampgroundBySlug($slug);
        if (!$campground) {
            throw new \Exception('Kamp tapılmadı', 404);
        }

        $user = auth_user();
        $userId = (int) ($user['id'] ?? 0);

        // Təsdiqlənməmiş (gözləyən / rədd edilmiş) düşərgəni yalnız sahibi və admin görür
        $isOwner = $userId && $userId === (int) $campground->user_id;
        if ($campground->status !== 'approved' && !$isOwner && !is_admin()) {
            throw new \Exception('Kamp tapılmadı', 404);
        }

        // Səhifə üçün lazım olan əlavə məlumatlar
        $author    = $this->model->getAuthor((int) $campground->user_id);
        $reviews   = $this->model->getReviews((int) $campground->id, $userId);
        $rating    = $this->model->getRating((int) $campground->id);
        $amenities = $this->model->getAmenities((int) $campground->id);
        // İstifadəçi artıq rəy yazıbsa "Rəy yaz" düyməsi göstərilmir
        $hasReview = $userId && $this->model->hasReview((int) $campground->id, $userId);

        $this->setMeta('YelpCamp :: ' . $campground->title, h(mb_substr($campground->description, 0, 150)));
        $this->set(compact('campground', 'author', 'reviews', 'rating', 'amenities', 'user', 'hasReview'));
    }
}
