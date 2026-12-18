<?php

namespace app\controllers;

use app\models\Camp;

/**
 * İstifadəçinin öz düşərgələri: əlavə, redaktə, silmə (ünvan: /camp/add, /camp/edit?id=3, /camp/delete)
 * Siyahı kabinetdədir (/user/cabinet). Başqasının düşərgəsinə toxunmaq olmaz.
 * @property Camp $model
 */
class CampController extends AppController
{
    // /camp/add — yeni düşərgə (GET — forma, POST — yadda saxla)
    public function addAction()
    {
        $user = $this->requireLogin();

        if (is_post()) {
            $this->requireCsrf();
            $this->model->load($_POST);
            $amenityIds = array_map('intval', (array) ($_POST['amenities'] ?? []));
            if ($this->model->validateForm() && $this->model->handleImage($_FILES['image_file'] ?? null)) {
                // Admin təsdiqləyənə qədər saytda görünmür
                $id = $this->model->save(0, (int) $user['id'], $amenityIds, 'pending');
                flash('success', 'Düşərgə göndərildi — admin təsdiqləyəndən sonra saytda görünəcək');
                redirect("camp/edit?id={$id}");
            }
            flash('danger', $this->model->getErrors());
            $campground = $this->model->attributes;
            $selected = $amenityIds;
        } else {
            $campground = $this->model->attributes;
            $selected = [];
        }
        $this->renderForm($campground, $selected, 0, 'YelpCamp :: Yeni düşərgə');
    }

    // /camp/edit?id=3 — öz düşərgəsini redaktə
    public function editAction()
    {
        $user = $this->requireLogin();
        $id = (int) ($_GET['id'] ?? 0);
        $row = $this->model->findOwned($id, (int) $user['id']);
        if (!$row) {
            throw new \Exception('Düşərgə tapılmadı', 404);
        }

        if (is_post()) {
            $this->requireCsrf();
            $this->model->attributes['image'] = $row['image'];
            $this->model->load($_POST);
            $amenityIds = array_map('intval', (array) ($_POST['amenities'] ?? []));
            if ($this->model->validateForm($id) && $this->model->handleImage($_FILES['image_file'] ?? null, $row['image'])) {
                // Sahib dəyişmir — həmişə özü. Dəyişiklikdən sonra düşərgə yenidən admin təsdiqinə düşür
                $this->model->save($id, (int) $user['id'], $amenityIds, 'pending');
                flash('success', 'Dəyişikliklər yadda saxlandı — admin təsdiqləyəndən sonra saytda görünəcək');
                redirect("camp/edit?id={$id}");
            }
            flash('danger', $this->model->getErrors());
            $campground = $this->model->attributes;
            $selected = $amenityIds;
        } else {
            $campground = $row;
            $selected = $this->model->getAmenityIds($id);
        }
        $this->renderForm($campground, $selected, $id, 'YelpCamp :: Düşərgəni redaktə et');
    }

    // POST /camp/delete — öz düşərgəsini silir (rəyləri də silinir)
    public function deleteAction()
    {
        $user = $this->requireLogin();
        $this->requireCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        if ($this->model->findOwned($id, (int) $user['id'])) {
            $this->model->delete($id);
            flash('success', 'Düşərgə silindi');
        } else {
            flash('danger', 'Düşərgə tapılmadı');
        }
        redirect('user/cabinet');
    }

    // Forma admin paneldəkinin eynisidir (app/views/admin/campground/form.php), yalnız ünvanlar fərqlidir
    protected function renderForm(array $campground, array $selected, int $id, string $title): void
    {
        $amenities = $this->model->getAllAmenities();
        $base = 'camp';               // forma camp/add, camp/edit?id=... ünvanına göndərilir
        $backUrl = 'user/cabinet';    // "Geri" düyməsi
        $this->view = 'form';
        $this->setMeta($title);
        $this->set(compact('campground', 'amenities', 'selected', 'id', 'base', 'backUrl'));
    }
}
