<?php

class AuthController extends Controller {
    private $staffModel;

    public function __construct() {
        $this->staffModel = $this->model("staffmodel");
    }

    public function index() {
        if (isset($_SESSION['staff'])) {
            header("Location: " . BASE_URL . "productcontroller");
            exit;
        }
        $this->view("login");
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }

        $email = isset($_POST['staff_email']) ? trim($_POST['staff_email']) : '';
        $password = isset($_POST['staff_password']) ? $_POST['staff_password'] : '';
        $turnstileToken = isset($_POST['cf-turnstile-response']) ? $_POST['cf-turnstile-response'] : '';

        if ($email === '' || $password === '') {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Please enter both email and password!'
            ];
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }

        if ($turnstileToken === '') {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Please complete the CAPTCHA verification!'
            ];
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }

        $secretKey = '0x4AAAAAAG9v50UxNbu3Tf-NGa9lOBcWZ8A';
        $verifyUrl = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
        $postData = http_build_query([
            'secret' => $secretKey,
            'response' => $turnstileToken,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $verifyUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        $verifyResponse = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($verifyResponse === false || $curlError !== '') {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'cURL Error: ' . $curlError
            ];
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }

        $responseData = json_decode($verifyResponse, true);
        if (!$responseData || empty($responseData['success'])) {
            $errCodes = isset($responseData['error-codes']) ? implode(', ', $responseData['error-codes']) : 'unknown';
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'CAPTCHA failed (' . $errCodes . ')'
            ];
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }

        $staff = $this->staffModel->verifyLogin($email, $password);

        if ($staff) {
            $_SESSION['staff'] = [
                'staff_num' => $staff['fld_staff_num'],
                'staff_name' => $staff['fld_staff_name'],
                'staff_email' => $staff['fld_staff_email'],
                'staff_role' => $staff['fld_staff_role']
            ];

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Welcome back, ' . $staff['fld_staff_name'] . '!'
            ];
            header("Location: " . BASE_URL . "productcontroller");
            exit;
        }

        $_SESSION['flash'] = [
            'type' => 'danger',
            'message' => 'Invalid email or password!'
        ];
        header("Location: " . BASE_URL . "authcontroller");
        exit;
    }

    public function logout() {
        unset($_SESSION['staff']);
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'You have been logged out.'
        ];
        header("Location: " . BASE_URL . "authcontroller");
        exit;
    }
}

?>