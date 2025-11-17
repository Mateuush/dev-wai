<?php

require_once 'render.php';

class Controller {
    private $viewName;
    protected $data = [];
    protected $model;

    protected function setView(string $viewName) 
    {
        $this->viewName = $viewName;
    }

    protected function renderView($viewName = null) 
    {
        if ($this->getUserId()) {
            $this->data['login'] = $_SESSION['login'] ?? 'login';
            $this->data['profileImg'] = $_SESSION['profile_img'] ?? 'profile_img';
        }
        render($viewName ?? $this->viewName ?? 'not_found', $this->data);
    }

    protected function showError(string $errorMsg) 
    {
        $this->data['error'] = $errorMsg;
        $this->renderView();
    }

    protected function wasNecessaryDataProvided(array $expectedData): bool 
    {
        $requestData = [];

        switch($_SERVER['REQUEST_METHOD']) {
            case 'POST':
                $requestData = $_POST;
                break;
            case 'GET':
                $requestData = $_GET;
                break;
        }

        foreach($expectedData as $name) {
            if (empty(trim($requestData[$name]))) return false;
        }

        return true;
    }

    protected function redirectTo(string $path) {
        header("Location: $path");
        exit;
    }

    protected function setUserId($userId) {
        $_SESSION['user_id'] = (string)$userId;
    }

    protected function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    protected function removeSession() {
        $_SESSION = [];
        session_destroy();
    }
}