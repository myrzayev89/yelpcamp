<?php

namespace app\controllers;

use app\models\User;

/**
 * İstifadəçi: giriş, qeydiyyat, çıxış və şəxsi kabinet
 * @property User $model
 */
class UserController extends AppController
{
    // POST /user/login — giriş (modal pəncərədən)
    public function loginAction()
    {
        // Ünvanı birbaşa açıblarsa — əsas səhifədə giriş pəncərəsini açırıq
        if (!is_post()) {
            $_SESSION['open_modal'] = 'loginModal';
            redirect(PATH);
        }
        $this->requireCsrf();

        $login = trim($_POST['login'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $user = ($login !== '' && $password !== '') ? $this->model->attempt($login, $password) : null;

        if (!$user) {
            flash('danger', 'İstifadəçi adı / email və ya şifrə yanlışdır');
            // Səhvdən sonra pəncərə yenidən açılsın, yazılan ad itməsin
            $_SESSION['open_modal'] = 'loginModal';
            $_SESSION['old'] = ['login' => $login];
            redirect();
        }

        // Sessiya ID-sini yeniləyirik (təhlükəsizlik üçün) və istifadəçini yadda saxlayırıq
        session_regenerate_id(true);
        $_SESSION['user'] = User::toSession($user);
        flash('success', "Xoş gəldiniz, {$user['username']}!");
        redirect();
    }

    // POST /user/signup — qeydiyyat (modal pəncərədən)
    public function signupAction()
    {
        if (!is_post()) {
            $_SESSION['open_modal'] = 'signupModal';
            redirect(PATH);
        }
        $this->requireCsrf();

        $this->model->load($_POST);
        if (!$this->model->validateSignup()) {
            flash('danger', $this->model->getErrors());
            $_SESSION['open_modal'] = 'signupModal';
            $_SESSION['old'] = [
                'username' => $this->model->attributes['username'],
                'email' => $this->model->attributes['email'],
            ];
            redirect();
        }

        // Qeydiyyatdan sonra avtomatik daxil olur
        $id = $this->model->create();
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $id,
            'username' => $this->model->attributes['username'],
            'email' => $this->model->attributes['email'],
            'role' => 'user',
        ];
        flash('success', 'Qeydiyyat uğurla tamamlandı. Xoş gəldiniz!');
        redirect();
    }

    // /user/logout — çıxış
    public function logoutAction()
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        flash('success', 'Hesabdan çıxdınız');
        redirect(PATH);
    }

    // /user/cabinet — şəxsi kabinet: profil, şifrə, düşərgələrim, rəylərim
    public function cabinetAction()
    {
        $user = $this->requireLogin();
        $reviews = $this->model->getReviews($user['id']);
        $camps = (new \app\models\Camp())->getByUser((int) $user['id']);
        $this->setMeta('YelpCamp :: Kabinetim');
        $this->set(compact('user', 'reviews', 'camps'));
    }

    // POST /user/profile — ad və email-i dəyişmək
    public function profileAction()
    {
        $user = $this->requireLogin();
        $this->requireCsrf();

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if ($this->model->updateProfile($user['id'], $username, $email)) {
            $_SESSION['user']['username'] = $username;
            $_SESSION['user']['email'] = $email;
            flash('success', 'Profil yeniləndi');
        } else {
            flash('danger', $this->model->getErrors());
        }
        redirect('user/cabinet');
    }

    // POST /user/password — şifrəni dəyişmək
    public function passwordAction()
    {
        $user = $this->requireLogin();
        $this->requireCsrf();

        $ok = $this->model->changePassword(
            $user['id'],
            (string) ($_POST['current'] ?? ''),
            (string) ($_POST['password'] ?? ''),
            (string) ($_POST['password_confirm'] ?? '')
        );
        if ($ok) {
            session_regenerate_id(true);
            flash('success', 'Şifrə dəyişdirildi');
        } else {
            flash('danger', $this->model->getErrors());
        }
        redirect('user/cabinet');
    }
}
