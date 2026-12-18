<?php

namespace app\controllers\admin;

use app\models\admin\Campground;

/**
 * Düşərgələrin idarəsi: siyahı, əlavə, redaktə, silmə (ünvan: /admin/campground)
 * @property Campground $model
 */
class CampgroundController extends AppController
{
    public function indexAction()
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        // ?user_id=3 — yalnız həmin istifadəçinin düşərgələri (İstifadəçilər səhifəsindən keçid)
        $owner = $this->model->findUser((int) ($_GET['user_id'] ?? 0));
        $userId = $owner ? (int) $owner['id'] : 0;
        // ?status=pending — yalnız təsdiq gözləyənlər (boş — hamısı)
        $status = (string) ($_GET['status'] ?? '');
        if (!isset(Campground::STATUSES[$status])) {
            $status = '';
        }
        $pagination = $this->pagination($this->model->count($q, $userId, $status));
        $campgrounds = $this->model->getList($q, $pagination->getStart(), $pagination->perPage, $userId, $status);
        $counts = $this->model->countByStatus();
        $this->setMeta('Admin :: Düşərgələr');
        $this->set(compact('campgrounds', 'pagination', 'q', 'owner', 'status', 'counts'));
    }

    // /admin/campground/add — yeni düşərgə (GET — forma, POST — yadda saxla)
    // /admin/campground/add?user_id=3 — sahibi əvvəlcədən seçilmiş (İstifadəçilər səhifəsindən)
    public function addAction()
    {
        if (is_post()) {
            $this->requireCsrf();
            $this->model->load($_POST);
            $amenityIds = array_map('intval', (array) ($_POST['amenities'] ?? []));
            $valid = $this->model->validateForm();
            $userId = $this->ownerFromPost(); // validate() xətaları sıfırladığı üçün ondan sonra
            if ($valid && $userId && $this->model->handleImage($_FILES['image_file'] ?? null)) {
                $id = $this->model->save(0, $userId, $amenityIds);
                flash('success', 'Düşərgə əlavə edildi');
                redirect(ADMIN . "/campground/edit?id={$id}");
            }
            flash('danger', $this->model->getErrors());
            $campground = $this->model->attributes;
            $selected = $amenityIds;
        } else {
            $campground = $this->model->attributes;
            $selected = [];
            $owner = $this->model->findUser((int) ($_GET['user_id'] ?? 0));
            $userId = $owner ? (int) $owner['id'] : (int) auth_user()['id'];
        }
        $amenities = $this->model->getAllAmenities();
        $users = $this->model->getUsers();
        $this->view = 'form';
        $this->setMeta('Admin :: Yeni düşərgə');
        $this->set(compact('campground', 'amenities', 'selected', 'users', 'userId') + ['id' => 0]);
    }

    // /admin/campground/edit?id=3 — redaktə
    public function editAction()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $row = $this->model->find($id);
        if (!$row) {
            throw new \Exception('Düşərgə tapılmadı', 404);
        }

        if (is_post()) {
            $this->requireCsrf();
            $this->model->attributes['image'] = $row['image'];
            $this->model->load($_POST);
            $amenityIds = array_map('intval', (array) ($_POST['amenities'] ?? []));
            $valid = $this->model->validateForm($id);
            $userId = $this->ownerFromPost();
            if ($valid && $userId && $this->model->handleImage($_FILES['image_file'] ?? null, $row['image'])) {
                $this->model->save($id, $userId, $amenityIds);
                flash('success', 'Dəyişikliklər yadda saxlandı');
                redirect(ADMIN . "/campground/edit?id={$id}");
            }
            flash('danger', $this->model->getErrors());
            $campground = $this->model->attributes;
            $selected = $amenityIds;
        } else {
            $campground = $row;
            $selected = $this->model->getAmenityIds($id);
            $userId = (int) $row['user_id'];
        }
        $amenities = $this->model->getAllAmenities();
        $users = $this->model->getUsers();
        $this->view = 'form';
        $this->setMeta('Admin :: Düşərgəni redaktə et');
        $this->set(compact('campground', 'amenities', 'selected', 'id', 'users', 'userId'));
    }

    // POST /admin/campground/approve — dərc et (saytda görünür)
    public function approveAction()
    {
        $this->changeStatus('approved', 'Düşərgə dərc olundu');
    }

    // POST /admin/campground/reject — rədd et (silinmir, sahibi kabinetində görür və düzəldə bilər)
    public function rejectAction()
    {
        $this->changeStatus('rejected', 'Düşərgə rədd edildi');
    }

    protected function changeStatus(string $status, string $message): void
    {
        $this->requireCsrf();
        if ($this->model->setStatus((int) ($_POST['id'] ?? 0), $status)) {
            flash('success', $message);
        } else {
            flash('danger', 'Düşərgə tapılmadı');
        }
        redirect();
    }

    // POST /admin/campground/delete — sil (rəyləri də silinir)
    public function deleteAction()
    {
        $this->requireCsrf();
        $this->model->delete((int) ($_POST['id'] ?? 0));
        flash('success', 'Düşərgə silindi');
        redirect(ADMIN . '/campground');
    }

    // Formadakı "Sahibi" — bazada olan istifadəçi olmalıdır, yoxsa xəta (0 qaytarır)
    protected function ownerFromPost(): int
    {
        $owner = $this->model->findUser((int) ($_POST['user_id'] ?? 0));
        if (!$owner) {
            $this->model->addError('user_id', 'Düşərgənin sahibini (istifadəçini) seçin');
            return 0;
        }
        return (int) $owner['id'];
    }
}
