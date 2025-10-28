<?php
namespace App\Modules\User;

class UserController
{
    public function showLogin(): void
    {
        session_start();
        $csrf = $this->generateCsrfToken();
        $error = $_SESSION["auth_error"] ?? "";
        unset($_SESSION["auth_error"]);

        $this->render("login.php", [
            "csrf" => $csrf,
            "error" => $error,
        ]);
    }

    public function login(): void
    {
        session_start();
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /login", true, 303);
            exit();
        }

        $token = $_POST["_csrf"] ?? "";
        if (
            !isset($_SESSION["csrf"]) ||
            !hash_equals((string) $_SESSION["csrf"], (string) $token)
        ) {
            $_SESSION["auth_error"] = "Invalid CSRF token";
            header("Location: /login", true, 303);
            exit();
        }

        // TODO: implement actual authentication using Models/DB
        $_SESSION["auth_error"] = "Authentication not implemented";
        header("Location: /login", true, 303);
        exit();
    }

    private function render(string $viewFile, array $vars = []): void
    {
        $viewPath = __DIR__ . "/../../Views/auth/" . ltrim($viewFile, "/");
        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo "View not found: " . htmlspecialchars($viewPath);
            exit();
        }
        extract($vars, EXTR_SKIP);
        require $viewPath;
    }

    private function generateCsrfToken(): string
    {
        if (empty($_SESSION["csrf"])) {
            try {
                $_SESSION["csrf"] = bin2hex(random_bytes(16));
            } catch (\Exception $e) {
                $_SESSION["csrf"] = bin2hex(openssl_random_pseudo_bytes(16));
            }
        }
        return (string) $_SESSION["csrf"];
    }
}
