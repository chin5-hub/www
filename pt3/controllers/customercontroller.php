<?php

class CustomerController extends Controller {
    private $model;

    public function __construct() {
        $this->requireAdmin();
        $this->model = $this->model("customermodel");
    }

    public function index() {
        $customers = $this->model->readAll();
        $this->view("customers", ["customers" => $customers]);
    }

    public function save() {
        $data = $_POST;
        $this->model->create($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Customer added successfully!'
        ];
        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

    public function edit($id) {
        $acustomer = $this->model->readById($id);

        if (!$acustomer) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Customer not found!'
            ];
            header("Location: " . BASE_URL . "customercontroller");
            exit;
        }

        $this->view("customers", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->model->update($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Customer updated successfully!'
        ];
        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

    public function delete($id) {
        $acustomer = $this->model->readById($id);
        if (!$acustomer) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Customer not found!'
            ];
            header("Location: " . BASE_URL . "customercontroller");
            exit;
        }

        $this->model->delete($id);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Customer deleted successfully!'
        ];
        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }
}
?>