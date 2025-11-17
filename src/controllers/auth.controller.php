<?php

require_once '../utils/Controller.php';
require_once '../models/user.model.php';
require_once '../utils/File.php';

class AuthController extends Controller {
    public function __construct() {
        $this->model = new UserModel();
    }

    public function loginPage() {
        if ($this->getUserId() !== null) {
            $this->redirectTo('/');
        }

        $this->renderView('login');
    }

    public function registerPage() {
        $this->renderView('register');
    }

    public function loginAction() {
        $this->setView('login');

        if (!$this->wasNecessaryDataProvided(['login','pass'])) {
            $this->showError('Nie wprowadzono wymaganych danych');
        }

        $login = $_POST['login'];
        $pass = $_POST['pass'];

        $userData = $this->model->getUserByLogin($login);

        if ($userData == null || !password_verify($pass, $userData['password'])) {
            $this->showError('Nieprawidłowe dane');
        }

        $this->setUserId($userData['_id']);
        $_SESSION['login'] = $userData['login'];
        $this->data['success'] = true;
        $this->renderView();
    }

    public function registerAction() {
        $this->setView('register');

        if (!$this->wasNecessaryDataProvided(['email','login','pass','repass'])) {
            $this->showError('Nie wprowadzono wymaganych danych');
        }

        $login = $_POST['login'];
        $email = $_POST['email'];
        $pass = $_POST['pass'];
        $repass = $_POST['repass'];

        if ($pass !== $repass) {
            $this->showError('Hasła są różne');
        }

        if ($this->model->isLoginOccupied($login)) {
            $this->showError('Login zajęty');
        }

        $file = new File('image');

        if (!$file->uploadSuccess()) {
            $this->showError('Nie przesłano pliku');
        }

        if (!$file->isSizeOk(1)) {
            $this->showError('Rozmiar zbyt duży');
        }

        if (!$file->isTypeOk($file->allowedTypes)) {
            $this->showError('Niedozwolony typ. Można tylko .jpg i .png');
        }

        //! TODO miniaturka dla usera

        $insertResult = $this->model->createNewUser($email, $login, $pass);
        $userId = $insertResult->getInsertedId();
        $this->setUserId($userId);
        $userData = $this->model->getUserById($userId);
        $_SESSION['login'] = $userData['login'];
        $this->data['success'] = true;
        $this->renderView();
    }

    public function logout() {
        $this->removeSession();
        $this->redirectTo('/login');
    }
}
