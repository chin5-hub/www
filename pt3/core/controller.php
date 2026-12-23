<?php

class Controller {
    
    protected function model($model) {
        require_once "models/$model.php";
        return new $model();
    }

    protected function view($view, $data = []) {
        extract($data);
        require "views/$view.php";
    }

    protected function requireLogin() {
        if (!isset($_SESSION['staff'])) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Please login first!'
            ];
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }
    }

    protected function requireAdmin() {
        $this->requireLogin();

        if (($_SESSION['staff']['staff_role'] ?? '') !== 'Admin') {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Access denied! Admin only.'
            ];
            header("Location: " . BASE_URL . "productcontroller");
            exit;
        }
    }
}

?>