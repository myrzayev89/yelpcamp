<?php

namespace app\controllers\admin;

use app\models\admin\Main;

/**
 * Admin panelin əsas səhifəsi (ünvan: /admin): statistika və son gözləyən rəylər
 * @property Main $model
 */
class MainController extends AppController
{
    public function indexAction()
    {
        $stats = $this->model->getStats();
        $pending = $this->model->getLatestPending(5);
        $this->setMeta('Admin panel');
        $this->set(compact('stats', 'pending'));
    }
}
