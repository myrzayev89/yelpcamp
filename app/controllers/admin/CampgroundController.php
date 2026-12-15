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
        $pagination = $this->pagination($this->model->count($q));
        $campgrounds = $this->model->getList($q, $pagination->getStart(), $pagination->perPage);
        $this->setMeta('Admin :: Düşərgələr');
        $this->set(compact('campgrounds', 'pagination', 'q'));
    }

    // /admin/campground/add — yeni düşərgə (GET — forma, POST — yadda saxla)
    public function addAction()
    {
        if (is_post()) {
            $this->requireCsrf();
            $this->model->load($_POST);
            $amenityIds = array_map('intval', (array) ($_POST['amenities'] ?? []));
            if ($this->model->validateForm() && $this->model->handleImage($_FILES['image_file'] ?? null)) {
                $id = $this->model->save(0, auth_user()['id'], $amenityIds);
                flash('success', 'Düşərgə əlavə edildi');
                redirect(ADMIN . "/campground/edit?id={$id}");
            }
            flash('danger', $this->model->getErrors());
            $campground = $this->model->attributes;
            $selected = $amenityIds;
        } else {
            $campground = $this->model->attributes;
            $selected = [];
        }
        $amenities = $this->model->getAllAmenities();
        $this->view = 'form';
        $this->setMeta('Admin :: Yeni düşərgə');
        $this->set(compact('campground', 'amenities', 'selected') + ['id' => 0]);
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
            if ($this->model->validateForm($id) && $this->model->handleImage($_FILES['image_file'] ?? null, $row['image'])) {
                $this->model->save($id, (int) $row['user_id'], $amenityIds);
                flash('success', 'Dəyişikliklər yadda saxlandı');
                redirect(ADMIN . "/campground/edit?id={$id}");
            }
            flash('danger', $this->model->getErrors());
            $campground = $this->model->attributes;
            $selected = $amenityIds;
        } else {
            $campground = $row;
            $selected = $this->model->getAmenityIds($id);
        }
        $amenities = $this->model->getAllAmenities();
        $this->view = 'form';
        $this->setMeta('Admin :: Düşərgəni redaktə et');
        $this->set(compact('campground', 'amenities', 'selected', 'id'));
    }

    // POST /admin/campground/delete — sil (rəyləri də silinir)
    public function deleteAction()
    {
        $this->requireCsrf();
        $this->model->delete((int) ($_POST['id'] ?? 0));
        flash('success', 'Düşərgə silindi');
        redirect(ADMIN . '/campground');
    }
}
