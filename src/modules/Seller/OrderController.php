<?php
namespace Modules\Seller;
use PDO;
use Modules\Seller\OrderModel;
use Core\NotificationService;

class OrderController {
    private function checkSellerSession(PDO $pdo): ?int {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user']['user_id']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'SELLER') {
            header('Location: /login');
            exit;
        }

        if (!isset($_SESSION['store_id'])) {
            $stmt = $pdo->prepare("SELECT store_id FROM stores WHERE user_id = ?");
            $stmt->execute([$_SESSION['user']['user_id']]);
            $store = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($store) {
                $_SESSION['store_id'] = $store['store_id'];
            } else {
                die('Akun seller Anda tidak terasosiasi dengan toko. Hubungi administrator.');
            }
        }
        
        return (int) $_SESSION['store_id'];
    }
    /**
     * API: Mengambil daftar order berdasarkan filter
     * Route: GET /api/seller/orders
     */
    public function handleGetOrders() {
        header('Content-Type: application/json');
        $pdo = \Core\Database::getInstance();
        try {
            $store_id = $this->checkSellerSession($pdo);
            $status = isset($_GET['status']) ? trim($_GET['status']) : null;
            $search = isset($_GET['search']) ? trim($_GET['search']) : null;
            $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
            $limit = isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 8;
            $offset = ($page - 1) * $limit;

            // Panggil model
            $model = new OrderModel();
            $orders = $model->getOrdersByStore($store_id, $status, $search, $limit, $offset);
            $total = $model->countOrdersByStore($store_id, $status, $search);

            // Kirim response sukses
            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'message' => 'Data order berhasil diambil',
                'data' => [
                    'orders' => $orders,
                    'pagination' => [
                        'page' => $page,
                        'limit' => $limit,
                        'total' => $total,
                        'total_pages' => ceil($total / $limit)
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * API: Mengambil detail order
     * Route: GET /api/seller/order/{id}
     */
    public function handleGetOrderDetail($order_id) {
        header('Content-Type: application/json');
        $pdo = \Core\Database::getInstance();

        try {
            $store_id = $this->checkSellerSession($pdo);
            $order_id = (int) $order_id;

            // Panggil model
            $model = new OrderModel();
            $details = $model->getOrderDetails($order_id, $store_id);

            if (!$details) {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Order tidak ditemukan']);
                return;
            }

            // Kirim response sukses
            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'message' => 'Detail order berhasil diambil',
                'data' => $details
            ]);

        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * API: Approve order (waiting_approval -> approved)
     * Route: POST /api/seller/order/{id}/approve
     */
    public function handleApproveOrder( $order_id) {
        header('Content-Type: application/json');
        $pdo = \Core\Database::getInstance();
        try {
            $store_id = $this->checkSellerSession($pdo);
            $order_id = (int) $order_id;

            // Panggil model
            $model = new OrderModel();
            $buyer_id = $model->approveOrder($order_id, $store_id);

            if ($buyer_id) {
                NotificationService::send($buyer_id, [
                    'title' => 'Pesanan Diterima',
                    'body' => "Kabar baik! Pesanan Anda #${order_id} telah diterima oleh penjual.",
                    'url' => '/app/orders'
                ]);

                http_response_code(200);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Order berhasil di-approve'
                ]);
            } else {
                http_response_code(400);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Order tidak dapat di-approve. Pastikan order dalam status waiting_approval'
                ]);
            }

        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * API: Reject order dengan alasan
     * Route: POST /api/seller/order/{id}/reject
     */
    public function handleRejectOrder($order_id) {
        header('Content-Type: application/json');
        $pdo = \Core\Database::getInstance();
        try {
            $store_id = $this->checkSellerSession($pdo);
            $order_id = (int) $order_id;

            // Ambil alasan penolakan dari POST
            $reason = isset($_POST['reject_reason']) ? trim($_POST['reject_reason']) : null;

            // Validasi alasan
            if (empty($reason)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Alasan penolakan wajib diisi']);
                return;
            }

            if (strlen($reason) < 10) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Alasan penolakan minimal 10 karakter']);
                return;
            }

            // Panggil model
            $model = new OrderModel();
            $buyer_id = $model->rejectOrder($order_id, $store_id, $reason);

            if ($buyer_id) {
                NotificationService::send($buyer_id, [
                    'title' => 'Pesanan Ditolak',
                    'body' => "Maaf, pesanan Anda #${order_id} ditolak. Alasan: " . $reason,
                    'url' => '/app/orders'
                ]);

                http_response_code(200);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Order berhasil ditolak dan balance buyer dikembalikan'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal menolak order'
                ]);
            }

        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * API: Set delivery time dan ubah status ke on_delivery
     * Route: POST /api/seller/order/{id}/delivery
     */
    public function handleSetDelivery($order_id) {
        header('Content-Type: application/json');
        $pdo = \Core\Database::getInstance();
        try {
            $store_id = $this->checkSellerSession($pdo);
            $order_id = (int) $order_id;

            $delivery_time = isset($_POST['delivery_time']) ? trim($_POST['delivery_time']) : null;

            // Validasi delivery_time
            if (empty($delivery_time)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Waktu pengiriman wajib diisi']);
                return;
            }

            // Validasi format datetime
            $datetime = \DateTime::createFromFormat('Y-m-d H:i:s', $delivery_time);
            if (!$datetime || $datetime->format('Y-m-d H:i:s') !== $delivery_time) {
                $datetime = \DateTime::createFromFormat('Y-m-d', $delivery_time);
                if (!$datetime) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Format tanggal tidak valid (gunakan Y-m-d atau Y-m-d H:i:s)']);
                    return;
                }
                $delivery_time = $datetime->format('Y-m-d') . ' 23:59:59';
            }

            if ($datetime < new \DateTime()) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Waktu pengiriman tidak boleh di masa lalu']);
                return;
            }

            $model = new OrderModel();
            $buyer_id = $model->setOrderDelivery($order_id, $store_id, $delivery_time);

            if ($buyer_id) {
                NotificationService::send($buyer_id, [
                    'title' => 'Pesanan Dikirim',
                    'body' => "Pesanan Anda #${order_id} sedang dalam perjalanan!",
                    'url' => '/app/orders'
                ]);

                http_response_code(200);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Barang berhasil dikirim. Status diubah ke on_delivery'
                ]);
            } else {
                http_response_code(400);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal mengubah status. Pastikan order dalam status approved'
                ]);
            }

        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * FUNGSI UNTUK HALAMAN: Menampilkan halaman order management
     * Route: /seller/orders
     */
    public function showOrdersPage() {
        $pdo = \Core\Database::getInstance();
        $this->checkSellerSession($pdo);

        require_once __DIR__ . '/../../Views/seller/orders.php';
    }

    public function showOrderDetailPage($order_id) {
        $pdo = \Core\Database::getInstance();
        $this->checkSellerSession($pdo);

        $order_id = (int) $order_id;
        if ($order_id <= 0) {
            die('Invalid Order ID');
        }

        $view_data = [
            'order_id' => $order_id
        ];

        require_once __DIR__ . '/../../Views/seller/order-detail.php';
    }
}
?>