<?php

namespace app\controllers\admin;

use app\models\admin\User;

/**
 * İstifadəçilərin idarəsi: siyahı, rol dəyişmə, silmə (ünvan: /admin/user)
 * @property User $model
 */
class UserController extends AppController
{
    public function indexAction()
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $pagination = $this->pagination($this->model->count($q));
        $users = $this->model->getList($q, $pagination->getStart(), $pagination->perPage);
        $me = auth_user()['id'];
        $this->setMeta('Admin :: İstifadəçilər');
        $this->set(compact('users', 'pagination', 'q', 'me'));
    }

    // POST /admin/user/role — user ↔ admin (özünü dəyişmək olmaz)
    public function roleAction()
    {
        $this->requireCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === auth_user()['id']) {
            flash('danger', 'Öz rolunuzu dəyişə bilməzsiniz');
        } elseif ($this->model->toggleRole($id)) {
            flash('success', 'Rol dəyişdirildi');
        }
        redirect();
    }

    // POST /admin/user/delete — istifadəçini silir (rəyləri və düşərgələri də silinir)
    public function deleteAction()
    {
        $this->requireCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === auth_user()['id']) {
            flash('danger', 'Özünüzü silə bilməzsiniz');
        } else {
            $this->model->delete($id);
            flash('success', 'İstifadəçi silindi');
        }
        redirect();
    }
}
