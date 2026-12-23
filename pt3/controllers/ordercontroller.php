<?php

class OrderController extends Controller {
    private $orderModel;
    private $customerModel;
    private $staffModel;
    private $detailModel;

    public function __construct() {
        $this->requireLogin();
        $this->orderModel = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel = $this->model("staffmodel");
        $this->detailModel = $this->model("orderdetailmodel");
    }

    public function index() {
        $this->view("orders", [
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function save() {
        $data = $_POST;
        $orderNum = $this->orderModel->create($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Order added successfully!'
        ];
        header("Location: " . BASE_URL . "ordercontroller");
        exit;
    }

    public function edit($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Order not found!'
            ];
            header("Location: " . BASE_URL . "ordercontroller");
            exit;
        }

        $this->view("orders", [
            "aorder" => $order,
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->orderModel->update($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Order updated successfully!'
        ];
        header("Location: " . BASE_URL . "ordercontroller");
        exit;
    }

    public function delete($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Order not found!'
            ];
            header("Location: " . BASE_URL . "ordercontroller");
            exit;
        }

        $this->orderModel->delete($id);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Order deleted successfully!'
        ];
        header("Location: " . BASE_URL . "ordercontroller");
        exit;
    }

    public function invoice($id = null) {
        if ($id === null || $id === '') {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Order not found!'
            ];
            header("Location: " . BASE_URL . "ordercontroller");
            exit;
        }

        $order = $this->orderModel->readById($id);
        if (!$order) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Order not found!'
            ];
            header("Location: " . BASE_URL . "ordercontroller");
            exit;
        }

        $this->view("invoice", [
            "order"    => $order,
            "customer" => $this->customerModel->readById($order['fld_customer_num']),
            "staff"    => $this->staffModel->readById($order['fld_staff_num']),
            "details"  => $this->detailModel->readByOrder($id)
        ]);
    }
}

?>