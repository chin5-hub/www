<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->requireLogin();
        $this->model = $this->model("productmodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $this->view("products", ["products" => $records]);
    }

    private function handleImageUpload($existingImage = '') {
        if (!isset($_FILES['product_image']) || $_FILES['product_image']['error'] === UPLOAD_ERR_NO_FILE) {
            return ['status' => true, 'filename' => $existingImage];
        }

        if ($_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
            return ['status' => false, 'message' => 'Image upload failed. Please try again.'];
        }

        $file = $_FILES['product_image'];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowedExtensions)) {
            return ['status' => false, 'message' => 'Invalid image format. Only JPG, JPEG, PNG, GIF, and WEBP are allowed.'];
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return ['status' => false, 'message' => 'Image size must not exceed 2MB.'];
        }

        $uploadDir = 'images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = uniqid('prod_', true) . '.' . $extension;
        $targetPath = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['status' => false, 'message' => 'Failed to save uploaded image.'];
        }

        return ['status' => true, 'filename' => $filename];
    }

    public function save() {
        $this->requireAdmin();
        $data = $_POST;

        $upload = $this->handleImageUpload('');
        if (!$upload['status']) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => $upload['message']
            ];
            header("Location: " . BASE_URL . "productcontroller");
            exit;
        }

        $data['product_image'] = $upload['filename'];
        $this->model->create($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Product added successfully!'
        ];
        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    public function edit($id) {
        $this->requireAdmin();
        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Product not found!'
            ];
            header("Location: " . BASE_URL . "productcontroller");
            exit;
        }

        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        $this->requireAdmin();
        $data = $_POST;
        $existingImage = $data['existing_image'] ?? '';

        $upload = $this->handleImageUpload($existingImage);
        if (!$upload['status']) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => $upload['message']
            ];
            header("Location: " . BASE_URL . "productcontroller/edit/" . urlencode($data['original_product_num'] ?? $data['product_num']));
            exit;
        }

        $data['product_image'] = $upload['filename'];
        $this->model->update($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Product updated successfully!'
        ];
        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    public function delete($id) {
        $this->requireAdmin();
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Product not found!'
            ];
            header("Location: " . BASE_URL . "productcontroller");
            exit;
        }

        $this->model->delete($id);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Product deleted successfully!'
        ];
        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }
}
?>