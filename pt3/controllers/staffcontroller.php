<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->requireAdmin();
        $this->model = $this->model("staffmodel");
    }

    public function index() {
        $staffs = $this->model->readAll();
        $this->view("staffs", ["staffs" => $staffs]);
    }

    public function save() {
        $data = $_POST;

        if (!isset($data['staff_password']) || trim($data['staff_password']) === '') {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Password is required for new staff!'
            ];
            header("Location: " . BASE_URL . "staffcontroller");
            exit;
        }

        if (!isset($data['staff_role']) || trim($data['staff_role']) === '') {
            $data['staff_role'] = 'Normal Staff';
        }

        $this->model->create($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Staff added successfully!'
        ];
        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    public function edit($id) {
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Staff not found!'
            ];
            header("Location: " . BASE_URL . "staffcontroller");
            exit;
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;

        if (!isset($data['staff_role']) || trim($data['staff_role']) === '') {
            $data['staff_role'] = 'Normal Staff';
        }

        if (!isset($data['staff_password'])) {
            $data['staff_password'] = '';
        }

        $this->model->update($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Staff updated successfully!'
        ];
        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    public function delete($id) {
        $astaff = $this->model->readById($id);
        if (!$astaff) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Staff not found!'
            ];
            header("Location: " . BASE_URL . "staffcontroller");
            exit;
        }

        $this->model->delete($id);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Staff deleted successfully!'
        ];
        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }
}

?>