<?php
namespace Modules\User;

class UserController
{
    private const VIEWS_PATH = __DIR__ . '/../../Views/';

    private function userService(): UserService
    {
        $pdo = \Core\Database::getInstance();
        return new UserService($pdo, __DIR__ . '/../../../public/uploads');
    }

    // GET
    public function showLogin(): void
    {
        $csrf = $this->generateCsrfToken();
        $errors = $_SESSION['auth_errors'] ?? [];
        unset($_SESSION['auth_errors']);

        $this->render('auth/login.php', [
            'csrf' => $csrf,
            'errors' => $errors,
        ]);
    }

    public function showRegister(): void
    {
        $csrf = $this->generateCsrfToken();
        $errors = $_SESSION['register_errors'] ?? [];
        $input = $_SESSION['register_input'] ?? [];
        $type = $_GET['type'] ?? $input['user_type'] ?? 'buyer';
        
        unset($_SESSION['register_errors']);
        unset($_SESSION['register_input']);

        $this->render('auth/register.php', array_merge([
            'csrf' => $csrf,
            'errors' => $errors,
            'type' => $type,
        ], $input));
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

        $pdo = \Core\Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM push_preferences WHERE user_id = ?');
        $stmt->execute([$_SESSION['user']['user_id']]);
        $push_preferences = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$push_preferences) {
            // Fallback for old users: create preferences if they don't exist
            $stmt = $pdo->prepare('INSERT INTO push_preferences (user_id) VALUES (?)');
            $stmt->execute([$_SESSION['user']['user_id']]);
            $push_preferences = [
                'user_id' => $_SESSION['user']['user_id'],
                'chat_enabled' => true, 
                'auction_enabled' => true, 
                'order_enabled' => true
            ];
        }

        $this->render('auth/profile.php', [
            'csrf' => $csrf,
            'user' => $_SESSION['user'],
            'flash' => $flash,
            'push_preferences' => $push_preferences,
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
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'errors' => ['form' => ['Method not allowed']]], 405);
            }
            header('Location: /login', true, 303);
            exit;
        }

        $token = $this->getRequestCsrfToken();
        if (!isset($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], (string)$token)) {
            $errors = ['form' => ['Terjadi masalah keamanan. Silakan muat ulang halaman dan coba lagi.']];
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'errors' => $errors], 403);
            }
            $_SESSION['auth_errors'] = $errors;
            header('Location: /login', true, 303);
            exit;
        }

        $email = mb_strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $errors = [];

        if (empty($email)) {
            $errors['email'] = 'Email wajib diisi.';
        }
        if (empty($password)) {
            $errors['password'] = 'Password wajib diisi.';
        }

        if (!empty($errors)) {
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'errors' => $errors], 400);
            }
            $_SESSION['auth_errors'] = $errors;
            header('Location: /login', true, 303);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'errors' => $errors], 400);
            }
            $_SESSION['auth_errors'] = $errors;
            header('Location: /login', true, 303);
            exit;
        }

        $auth = $this->userService();
        $user = $auth->authenticate($email, $password);

        if (!$user) {
            $errors['form'] = ['Email atau password salah.'];
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'errors' => $errors], 401);
                return;
            }
            $_SESSION['auth_errors'] = $errors;
            header('Location: /login', true, 303);
            exit;
        }

        if (strtoupper($user->role) === 'ADMIN') {
            $errors['form'] = ['Admin accounts must log in through the admin dashboard.'];
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'errors' => $errors], 403);
                return;
            }
            $_SESSION['auth_errors'] = $errors;
            header('Location: /login', true, 303);
            exit;
        }

       session_regenerate_id(true);

        $_SESSION['user'] = [
            'user_id' => $user->user_id,
            'email'   => $user->email,
            'role'    => $user->role,
            'name'    => $user->name ?? '',
            'address' => $user->address ?? null,
        ];
        
        $role = strtoupper($user->role ?? 'BUYER');
        $redirect = '/products'; 

        if ($role === 'SELLER') {
            $pdo = \Core\Database::getInstance();
            $stmt = $pdo->prepare("SELECT store_id FROM stores WHERE user_id = ?");
            $stmt->execute([$user->user_id]);
            $store = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($store) {
                $_SESSION['store_id'] = $store['store_id'];
                $redirect = '/seller/dashboard'; 
            }
        }

        if ($this->isAjax()) {
            $this->jsonResponse(['success' => true, 'redirect' => $redirect]);
            return;
        }

        header('Location: ' . $redirect, true, 303);
        exit;
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'errors' => ['form' => ['Method not allowed']]], 405);
            }
            header('Location: /register', true, 303);
            exit;
        }

        $token = $this->getRequestCsrfToken();
        if (!isset($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], (string)$token)) {
            $errors = ['form' => ['Terjadi masalah keamanan. Silakan muat ulang halaman dan coba lagi.']];
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'errors' => $errors], 403);
            }
            $_SESSION['register_errors'] = $errors;
            header('Location: /register', true, 303);
            exit;
        }

        $type = $_POST['user_type'] ?? 'buyer';
        $auth = $this->userService();

        if ($type === 'seller') {
            $file = $_FILES['logo'] ?? null;
            $res = $auth->registerSeller($_POST, $file);
        } else {
            $res = $auth->registerBuyer($_POST);
        }

        if (!$res['success']) {
            $errors = $res['errors'] ?? ['form' => ['Terjadi kesalahan.']];
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'errors' => $errors], 400);
                return;
            }
            $_SESSION['register_errors'] = $errors;
            $_SESSION['register_input'] = $_POST;
            header('Location: /register?type=' . $type, true, 303);
            exit;
        }

        $user = $res['user'];
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id' => $user->user_id,
            'email'   => $user->email,
            'role'    => $user->role,
            'name'    => $user->name ?? '',
            'address' => $user->address ?? null,
        ];

        $redirect = strtoupper($user->role) === 'SELLER' ? '/seller/dashboard' : '/products';

        if ($this->isAjax()) {
            $this->jsonResponse(['success' => true, 'redirect' => $redirect]);
            return;
        }

        header('Location: ' . $redirect, true, 303);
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

        $updated = User::updateProfile($_SESSION['user']['user_id'], $name, $address);

        if ($updated) {
            // update session copy
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['address'] = $address;
            $_SESSION['profile_flash'] = ['success' => true, 'message' => 'Profil berhasil diperbarui.'];
        } else {
            $_SESSION['profile_flash'] = ['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan. Coba lagi nanti.'];
        }

        header('Location: /profile', true, 303);
        exit;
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

        $auth = $this->UserService();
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

    public function updatePushPreferences(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->isAjax()) {
            $this->jsonResponse(['success' => false, 'error' => 'Invalid request'], 400);
            return;
        }
        if (empty($_SESSION['user'])) {
            $this->jsonResponse(['success' => false, 'error' => 'Authentication required'], 401);
            return;
        }

        $token = $this->getRequestCsrfToken();
        if (!isset($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], (string)$token)) {
            $this->jsonResponse(['success' => false, 'error' => 'Security token mismatch'], 403);
            return;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->jsonResponse(['success' => false, 'error' => 'Invalid JSON payload'], 400);
            return;
        }

        $valid_keys = ['chat_enabled', 'auction_enabled', 'order_enabled'];
        $updates = [];
        $params = [];
        foreach($valid_keys as $key) {
            if (isset($data[$key]) && is_bool($data[$key])) {
                $updates[] = "$key = :$key";
                $params[$key] = $data[$key];
            }
        }

        if (empty($updates)) {
            $this->jsonResponse(['success' => false, 'error' => 'No valid preferences to update'], 400);
            return;
        }
        
        $params['user_id'] = $_SESSION['user']['user_id'];
        $query = 'UPDATE push_preferences SET ' . implode(', ', $updates) . ' WHERE user_id = :user_id';

        try {
            $pdo = \Core\Database::getInstance();
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            $this->jsonResponse(['success' => true, 'message' => 'Preferences updated']);
        } catch (\PDOException $e) {
            error_log("Update push prefs error: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'error' => 'Failed to update preferences'], 500);
        }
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

    private function isAjax(): bool
    {
        $xhr = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        return strtolower($xhr) === 'xmlhttprequest' || stripos($accept, 'application/json') !== false;
    }
    
    private function getRequestCsrfToken(): string
    {
        if (!empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            return (string) $_SERVER['HTTP_X_CSRF_TOKEN'];
        }
        if (!empty($_SERVER['HTTP_X_CSRFTOKEN'])) { // alternate header name
            return (string) $_SERVER['HTTP_X_CSRFTOKEN'];
        }
        return (string) ($_POST['csrf_token'] ?? '');
    }

    /**
     * Kirim JSON response dan exit.
     */
    private function jsonResponse(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    public function getCurrentUser()
    {
        header('Content-Type: application/json');

        $user = $_SESSION['user'] ?? null;

        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthenticated']);
            return;
        }

        echo json_encode($user);
    }

    public function getCurrentUser_new()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Batasi hanya AJAX / fetch dari app
        $xhrHeader = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        if ($xhrHeader !== 'XMLHttpRequest') {
            http_response_code(404);
            exit;
        }

        $user = $_SESSION['user'] ?? null;

        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthenticated']);
            return;
        }

        header('Content-Type: application/json');
        echo json_encode($user);
    }
}