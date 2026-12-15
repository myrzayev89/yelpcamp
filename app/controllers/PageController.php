<?php

namespace app\controllers;

use RedBeanPHP\R;
use core\Db;

// Sadə məlumat səhifələri
class PageController extends AppController
{
    // Haqqımızda (ünvan: /about)
    public function aboutAction()
    {
        // Kiçik statistika: neçə kamp, istifadəçi və dərc olunmuş rəy var
        Db::getInstance();
        $stats = [
            'camps' => (int) R::count('campgrounds'),
            'users' => (int) R::count('users'),
            'reviews' => (int) R::count('reviews', "status = 'approved'"),
        ];
        $this->setMeta('YelpCamp :: Haqqımızda', 'YelpCamp — Azərbaycanın düşərgələri haqqında rəylər');
        $this->set(compact('stats'));
    }
}
