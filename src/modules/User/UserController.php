<?php
namespace Modules\User;

class UserController
{
    private const VIEWS_PATH = __DIR__ . '/../../Views/';

    private function authService(): AuthService
    {
        $pdo = \Core\Database::getInstance();
        return new AuthService($pdo, __DIR__ . '/../../../public/uploads');
    }

    // GET
    public function showLogin(): void
    {
        $csrf = $this->generateCsrfToken();
        $error = $_SESSION['auth_error'] ?? '';
        $success = $_SESSION['auth_success'] ?? '';
        unset($_SESSION['auth_error'], $_SESSION['auth_success']);

        $this->render('auth/login.php', [
            'csrf' => $csrf,
            'error' => $error,
            'success' => $success,
        ]);
    }

    public function showSignup(): void
    {
        $csrf = $this->generateCsrfToken();
        $error = $_SESSION['signup_error'] ?? '';
        $type = $_GET['type'] ?? 'buyer';
        unset($_SESSION['signup_error']);

        $this->render('auth/signup.php', [
            'csrf' => $csrf,
            'error' => $error,
            'type' => $type,
        ]);
    }

    public function showProfile(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login', true, 303);
            exit;
        }

        $csrf = $this->generateCsrfToken();
        $flash = $_SESSION['profile_flash'] ?? null;
        unset($_SESSION['profile_flash']);

        $this->render('profile/profile.php', [
            'csrf' => $csrf,
            'user' => $_SESSION['user'],
            'flash' => $flash,
        ]);
    }

    public function dashboard(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login', true, 303);
            exit;
        }
        // redirect based on role
        $role = $_SESSION['user']['role'] ?? 'BUYER';
        if (strtoupper($role) === 'SELLER') {
            header('Location: /seller/dashboard', true, 303);
            exit;
        }
        header('Location: /products', true, 303); // product discover for buyers
        exit;
    }

    // POST
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login', true, 303);
            exit;
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!isset($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], (string)$token)) {
            $_SESSION['auth_error'] = 'Terjadi masalah keamanan. Silakan muat ulang halaman dan coba lagi.';
            header('Location: /login', true, 303);
            exit;
        }

        $email = mb_strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['auth_error'] = 'Email dan password wajib diisi.';
            header('Location: /login', true, 303);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['auth_error'] = 'Format email tidak valid.';
            header('Location: /login', true, 303);
            exit;
        }

        // optional: enforce password policy on login too
        $pwErr = \Modules\User\AuthService::validatePasswordPolicy($password) ?? null;
        if ($pwErr) {
            // don't reveal too much detail, but use the same user-friendly messages
            $_SESSION['auth_error'] = $pwErr;
            header('Location: /login', true, 303);
            exit;
        }

        $auth = $this->authService();
        $user = $auth->authenticate($email, $password);

        if (!$user) {
            $_SESSION['auth_error'] = 'Email atau password salah.';
            header('Location: /login', true, 303);
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id' => $user['user_id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'name' => $user['name'] ?? '',
        ];
        $_SESSION['auth_success'] = 'Berhasil masuk.';

        // redirect per role
        if (strtoupper($user['role']) === 'SELLER') {
            header('Location: /seller/dashboard', true, 303);
            exit;
        }
        header('Location: /products', true, 303);
        exit;
    }

    public function signup(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /signup', true, 303);
            exit;
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!isset($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], (string)$token)) {
            $_SESSION['signup_error'] = 'Terjadi masalah keamanan. Silakan muat ulang halaman dan coba lagi.';
            header('Location: /signup', true, 303);
            exit;
        }

        $type = $_POST['user_type'] ?? 'buyer';
        $auth = $this->authService();

        if ($type === 'seller') {
            $file = $_FILES['logo'] ?? null;
            $res = $auth->registerSeller($_POST, $file);
        } else {
            $res = $auth->registerBuyer($_POST);
        }

        if (!$res['success']) {
            $_SESSION['signup_error'] = implode('; ', $res['errors'] ?? ['Terjadi kesalahan.']);
            header('Location: /signup', true, 303);
            exit;
        }

        $user = $res['user'];
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id' => $user['user_id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'name' => $user['name'] ?? '',
        ];
        $_SESSION['auth_success'] = 'Akun berhasil dibuat.';

        if (strtoupper($user['role']) === 'SELLER') {
            header('Location: /seller/dashboard', true, 303);
            exit;
        }
        header('Location: /products', true, 303);
        exit;
    }

    public function updateProfile(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /profile', true, 303);
            exit;
        }
        if (empty($_SESSION['user'])) {
            header('Location: /login', true, 303);
            exit;
        }
        $token = $_POST['csrf_token'] ?? '';
        if (!isset($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], (string)$token)) {
            $_SESSION['profile_flash'] = ['success' => false, 'message' => 'Terjadi masalah keamanan.'];
            header('Location: /profile', true, 303);
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        if ($name === '' || $address === '') {
            $_SESSION['profile_flash'] = ['success' => false, 'message' => 'Nama dan alamat tidak boleh kosong.'];
            header('Location: /profile', true, 303);
            exit;
        }

        try {
            $stmt = \Core\Database::getInstance()->prepare('UPDATE users SET name = :name, address = :address WHERE user_id = :id');
            $stmt->execute(['name' => $name, 'address' => $address, 'id' => $_SESSION['user']['user_id']]);

            // update session copy
            $_SESSION['user']['name'] = $name;
            $_SESSION['profile_flash'] = ['success' => true, 'message' => 'Profil berhasil diperbarui.'];
            header('Location: /profile', true, 303);
            exit;
        } catch (\PDOException $e) {
            error_log('profile update error: ' . $e->getMessage());
            $_SESSION['profile_flash'] = ['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan. Coba lagi nanti.'];
            header('Location: /profile', true, 303);
            exit;
        }
    }

    public function changePassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /profile', true, 303);
            exit;
        }
        if (empty($_SESSION['user'])) {
            header('Location: /login', true, 303);
            exit;
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!isset($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], (string)$token)) {
            $_SESSION['profile_flash'] = ['success' => false, 'message' => 'Terjadi masalah keamanan.'];
            header('Location: /profile', true, 303);
            exit;
        }

        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $conf = $_POST['confirm_password'] ?? '';

        if ($old === '' || $new === '' || $conf === '') {
            $_SESSION['profile_flash'] = ['success' => false, 'message' => 'Semua field password wajib diisi.'];
            header('Location: /profile', true, 303);
            exit;
        }
        if ($new !== $conf) {
            $_SESSION['profile_flash'] = ['success' => false, 'message' => 'Password baru dan konfirmasi tidak cocok.'];
            header('Location: /profile', true, 303);
            exit;
        }

        $auth = $this->authService();
        $res = $auth->changePassword($_SESSION['user']['user_id'], $old, $new);
        if (!$res['success']) {
            $_SESSION['profile_flash'] = ['success' => false, 'message' => implode('; ', $res['errors'] ?? ['Terjadi kesalahan'])];
            header('Location: /profile', true, 303);
            exit;
        }

        $_SESSION['profile_flash'] = ['success' => true, 'message' => 'Password berhasil diubah.'];
        header('Location: /profile', true, 303);
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path'    => $params['path'],
                'domain'  => $params['domain'],
                'secure'  => $params['secure'],
                'httponly'=> $params['httponly'],
                'samesite'=> $params['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
        header('Location: /login', true, 303);
        exit;
    }

    // UTILITIES
    private function render(string $viewFile, array $vars = []): void
    {
        $viewPath = self::VIEWS_PATH . ltrim($viewFile, '/');
        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo 'View not found: ' . htmlspecialchars($viewPath);
            exit;
        }
        extract($vars, EXTR_SKIP);
        require $viewPath;
    }

    private function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            try {
                $_SESSION['csrf'] = bin2hex(random_bytes(16));
            } catch (\Exception $e) {
                $_SESSION['csrf'] = bin2hex(openssl_random_pseudo_bytes(16));
            }
        }
        return (string)$_SESSION['csrf'];
    }
}