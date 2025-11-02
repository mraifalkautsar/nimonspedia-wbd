<?php
namespace Modules\User;

use Core\Database;

class BalanceController
{
    private function jsonResponse(bool $success, string $message, array $data = []): void
    {
        header('Content-Type: application/json');
        http_response_code($success ? 200 : 400); // Set status code
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message
        ], $data));
        exit;
    }

    public function topup(): void
    {
        if (empty($_SESSION['user']) || 
            strtoupper($_SESSION['user']['role']) !== 'BUYER' || 
            $_SERVER['REQUEST_METHOD'] !== 'POST') 
        {
            $this->jsonResponse(false, "Permintaan tidak valid.");
        }
        
        $token = $_POST['csrf_token'] ?? '';
        if (empty($token) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
            $this->jsonResponse(false, "Sesi tidak valid. Coba lagi.");
        }

        $amount = $_POST['amount'] ?? 0;
        
        if (filter_var($amount, FILTER_VALIDATE_INT) === false) {
             $this->jsonResponse(false, "Jumlah harus berupa angka.");
        }
        
        $amount = (int)$amount;
        
        if ($amount < 10000 || $amount % 1000 != 0) {
            $this->jsonResponse(false, "Jumlah top-up tidak valid. Minimum Rp 10.000 dan kelipatan Rp 1.000.");
        }

        try {
            $pdo = Database::getInstance();
            $user_id = $_SESSION['user']['user_id'];

            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE user_id = ?");
            $success = $stmt->execute([$amount, $user_id]);

            if ($success) {
                $stmt = $pdo->prepare("SELECT balance FROM users WHERE user_id = ?");
                $stmt->execute([$user_id]);
                $newBalance = $stmt->fetchColumn();
                
                $pdo->commit();

                $this->jsonResponse(true, 'Top-up sebesar Rp ' . number_format($amount, 0, ',', '.') . ' berhasil!', [
                    'new_balance_formatted' => 'Rp ' . number_format($newBalance, 0, ',', '.')
                ]);

            } else {
                $pdo->rollBack();
                $this->jsonResponse(false, "Gagal memperbarui balance. Hubungi admin.");
            }

        } catch (\PDOException $e) {
             $this->jsonResponse(false, "Terjadi kesalahan database. Coba lagi nanti.");
        }
    }
}

