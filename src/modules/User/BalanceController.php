<?php
namespace Modules\User;

use Core\Database;

class BalanceController
{
    public function topup(): void
    {
        if (empty($_SESSION['user']) || 
            strtoupper($_SESSION['user']['role']) !== 'BUYER' || 
            $_SERVER['REQUEST_METHOD'] !== 'POST') 
        {
            $this->redirectBackWithError("Permintaan tidak valid.");
        }
        
        $token = $_POST['csrf_token'] ?? '';
        if (empty($token) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
            $this->redirectBackWithError("Sesi tidak valid. Coba lagi.");
        }

        $amount = $_POST['amount'] ?? 0;
        
        if (filter_var($amount, FILTER_VALIDATE_INT) === false) {
             $this->redirectBackWithError("Jumlah harus berupa angka.");
        }
        
        $amount = (int)$amount;
        
        if ($amount < 10000 || $amount % 1000 != 0) {
            $this->redirectBackWithError("Jumlah top-up tidak valid. Minimum Rp 10.000 dan kelipatan Rp 1.000.");
        }

        try {
            $pdo = Database::getInstance();
            $user_id = $_SESSION['user']['user_id'];

            $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE user_id = ?");
            $success = $stmt->execute([$amount, $user_id]);

            if ($success) {
                $_SESSION['flash_message'] = [
                    'type' => 'success',
                    'message' => 'Top-up sebesar Rp ' . number_format($amount, 0, ',', '.') . ' berhasil!'
                ];
            } else {
                $this->redirectBackWithError("Gagal memperbarui balance. Hubungi admin.");
            }

        } catch (\PDOException $e) {
             $this->redirectBackWithError("Terjadi kesalahan database. Coba lagi nanti.");
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        if (str_contains($referer, '/login') || str_contains($referer, '/register')) {
            $referer = '/';
        }
        
        header('Location: ' . $referer, true, 303);
        exit;
    }

    private function redirectBackWithError(string $message): void
    {
        $_SESSION['flash_message'] = [
            'type' => 'error',
            'message' => $message
        ];
        
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
         if (str_contains($referer, '/login') || str_contains($referer, '/register')) {
            $referer = '/';
        }

        header('Location: ' . $referer, true, 303);
        exit;
    }
}

