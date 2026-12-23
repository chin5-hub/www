<?php

class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->requireLogin();
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
    }

    public function index($orderNum = null) {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($orderNum === null || $orderNum === '') {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Order not found!'
            ];
            header("Location: " . BASE_URL . "ordercontroller");
            exit;
        }

        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Order not found!'
            ];
            header("Location: " . BASE_URL . "ordercontroller");
            exit;
        }
        $_SESSION['current_order_num'] = $orderNum;
        $this->view("orderdetails", [
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll()
        ]);
    }

    public function save() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $data = $_POST;
        $this->detailModel->create($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Order detail added successfully!'
        ];
        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . $_SESSION['current_order_num']);
        exit;
    }

    public function edit($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Order detail not found!'
            ];
            $redirect = isset($_SESSION['current_order_num'])
                ? "orderdetailcontroller/index/" . $_SESSION['current_order_num']
                : "ordercontroller";
            header("Location: " . BASE_URL . $redirect);
            exit;
        }

        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "details"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }

    public function update() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $data = $_POST;
        $this->detailModel->update($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Order detail updated successfully!'
        ];
        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . $_SESSION['current_order_num']);
        exit;
    }

    public function delete($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Order detail not found!'
            ];
            $redirect = isset($_SESSION['current_order_num'])
                ? "orderdetailcontroller/index/" . $_SESSION['current_order_num']
                : "ordercontroller";
            header("Location: " . BASE_URL . $redirect);
            exit;
        }
        $this->detailModel->delete($id);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Order detail deleted successfully!'
        ];
        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . $_SESSION['current_order_num']);
        exit;
    }
}

?>