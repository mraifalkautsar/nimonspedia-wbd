<?php
namespace Modules\User;

use Core\Database;

class BalanceController
{
    private const MIDTRANS_SERVER_KEY = 'Mid-server-dnY94SMwblnd7KaO7FDJ4kOd'; 
    private const IS_PRODUCTION = false; // False untuk Sandbox

    private function jsonResponse(bool $success, string $message, array $data = []): void
    {
        header('Content-Type: application/json');
        http_response_code($success ? 200 : 400);
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message
        ], $data));
        exit;
    }

    public function topup(): void
    {
        if (empty($_SESSION['user']) || strtoupper($_SESSION['user']['role']) !== 'BUYER' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, "Permintaan tidak valid atau Anda bukan Buyer.");
        }
        
        $inputJSON = json_decode(file_get_contents('php://input'), true);

        $token = $inputJSON['csrf_token'] ?? $_POST['csrf_token'] ?? '';
        
        if (empty($token) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
            $this->jsonResponse(false, "Sesi tidak valid. Silakan refresh halaman.");
        }

        $amount = $inputJSON['amount'] ?? $_POST['amount'] ?? 0;
        
        if (filter_var($amount, FILTER_VALIDATE_INT) === false) {
             $this->jsonResponse(false, "Jumlah harus berupa angka.");
        }
        
        $amount = (int)$amount;
        
        if ($amount < 10000) {
            $this->jsonResponse(false, "Minimum top-up adalah Rp 10.000.");
        }

        try {
            $pdo = Database::getInstance();
            $user_id = $_SESSION['user']['user_id'];

            $orderId = sprintf('TOPUP-%d-%d-%s', $user_id, time(), substr(uniqid(), -4));

            $stmt = $pdo->prepare("
                INSERT INTO topups (user_id, order_id, amount, status, created_at) 
                VALUES (?, ?, ?, 'pending', NOW())
            ");
            
            if (!$stmt->execute([$user_id, $orderId, $amount])) {
                throw new \Exception("Gagal membuat data transaksi.");
            }
            $snapToken = $this->getSnapToken($orderId, $amount);

            if (!$snapToken) {
                throw new \Exception("Gagal menghubungkan ke Payment Gateway.");
            }

            $this->jsonResponse(true, "Order dibuat. Silakan selesaikan pembayaran.", [
                'snap_token' => $snapToken,
                'order_id' => $orderId
            ]);

        } catch (\Exception $e) {
             error_log("Topup Error: " . $e->getMessage());
             $this->jsonResponse(false, "Terjadi kesalahan: " . $e->getMessage());
        }
    }

    private function getSnapToken($orderId, $amount) {
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'email' => $_SESSION['user']['email'] ?? 'user@example.com',
                'first_name' => $_SESSION['user']['name'] ?? 'User',
            ]
        ];

        $auth = base64_encode(self::MIDTRANS_SERVER_KEY . ':');
        $url = self::IS_PRODUCTION 
            ? 'https://app.midtrans.com/snap/v1/transactions' 
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Basic ' . $auth
        ]);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 201 && $httpCode !== 200) {
            error_log("Midtrans Error [$httpCode]: " . $result);
            return null;
        }

        $json = json_decode($result, true);
        return $json['token'] ?? null;
    }
}