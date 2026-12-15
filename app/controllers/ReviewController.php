<?php

namespace app\controllers;

use app\models\Review;

/**
 * Rəylər: yazmaq və öz rəyini silmək
 * @property Review $model
 */
class ReviewController extends AppController
{
    // POST /review/add — "Rəy yaz" pəncərəsindən
    public function addAction()
    {
        $user = $this->requireLogin();
        $this->requireCsrf();

        $this->model->load($_POST);
        $slug = $this->model->campSlug((int) $this->model->attributes['campground_id']);
        if (!$slug) {
            throw new \Exception('Kamp tapılmadı', 404);
        }

        if (!$this->model->validateFor($user['id'])) {
            flash('danger', $this->model->getErrors());
            // Pəncərə yenidən açılsın, yazılan mətn itməsin
            $_SESSION['open_modal'] = 'reviewModal';
            $_SESSION['old'] = [
                'rating' => (string) $this->model->attributes['rating'],
                'body' => (string) $this->model->attributes['body'],
            ];
            redirect("campground/{$slug}");
        }

        $this->model->create($user['id']);
        flash('success', 'Rəyiniz göndərildi. Admin təsdiqlədikdən sonra dərc olunacaq.');
        redirect("campground/{$slug}");
    }

    // POST /review/delete — öz rəyini silmək (kabinetdən)
    public function deleteAction()
    {
        $user = $this->requireLogin();
        $this->requireCsrf();

        if ($this->model->deleteOwn((int) ($_POST['id'] ?? 0), $user['id'])) {
            flash('success', 'Rəy silindi');
        } else {
            flash('danger', 'Rəy tapılmadı');
        }
        redirect('user/cabinet');
    }
}
