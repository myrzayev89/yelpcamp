<?php

namespace app\controllers\admin;

use app\models\admin\Review;

/**
 * Rəylərin idarəsi: təsdiq, rədd, silmə (ünvan: /admin/review?status=pending)
 * @property Review $model
 */
class ReviewController extends AppController
{
    // Rəylərin siyahısı, statusa görə süzgəc
    public function indexAction()
    {
        $status = (string) ($_GET['status'] ?? 'pending');
        if (!isset(Review::STATUSES[$status]) && $status !== 'all') {
            $status = 'pending';
        }
        $pagination = $this->pagination($this->model->count($status));
        $reviews = $this->model->getList($status, $pagination->getStart(), $pagination->perPage);
        $counts = $this->model->countByStatus();

        $this->setMeta('Admin :: Rəylər');
        $this->set(compact('reviews', 'pagination', 'status', 'counts'));
    }

    // POST /admin/review/approve — dərc et
    public function approveAction()
    {
        $this->changeStatus('approved', 'Rəy dərc olundu');
    }

    // POST /admin/review/reject — rədd et (silinmir, müəllif kabinetində görür)
    public function rejectAction()
    {
        $this->changeStatus('rejected', 'Rəy rədd edildi');
    }

    // POST /admin/review/delete — tamamilə sil
    public function deleteAction()
    {
        $this->requireCsrf();
        $this->model->delete((int) ($_POST['id'] ?? 0));
        flash('success', 'Rəy silindi');
        redirect();
    }

    protected function changeStatus(string $status, string $message): void
    {
        $this->requireCsrf();
        if ($this->model->setStatus((int) ($_POST['id'] ?? 0), $status)) {
            flash('success', $message);
        } else {
            flash('danger', 'Rəy tapılmadı');
        }
        redirect();
    }
}
