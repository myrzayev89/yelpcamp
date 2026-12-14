<?php

namespace app\controllers;

use app\models\Main;
use core\Controller;

// Saytın əsas səhifəsinin controller-i

/** @property Main $model */
class MainController extends Controller
{
    // Əsas səhifə (ünvan: /)
    public function indexAction()
    {
        $campgrounds = $this->model->get_campgrounds();
        $this->setMeta('YelpCamp :: Düşərgələr');
        $this->set(compact('campgrounds'));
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

        // Səhifə üçün lazım olan əlavə məlumatlar
        $author    = $this->model->getAuthor((int) $campground->user_id);
        $reviews   = $this->model->getReviews((int) $campground->id);
        $rating    = $this->model->getRating((int) $campground->id);
        $amenities = $this->model->getAmenities((int) $campground->id);

        $this->setMeta('YelpCamp :: ' . $campground->title, mb_substr($campground->description, 0, 150));
        $this->set(compact('campground', 'author', 'reviews', 'rating', 'amenities'));
    }
}
