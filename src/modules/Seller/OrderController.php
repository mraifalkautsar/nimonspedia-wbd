<?php
namespace Modules\Seller;
use OrderModel;
use PDO;

class OrderController {

    /**
     * API: Mengambil daftar order berdasarkan filter
     * Route: GET /api/seller/orders
     */
    public function handleGetOrders() {
        header('Content-Type: application/json');
        $pdo = \Core\Database::getInstance();
        try {
            // Validasi session & role
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki akses']);
                return;
            }

            if (!isset($_SESSION['store_id'])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Store ID tidak tersedia']);
                return;
            }

            $store_id = (int) $_SESSION['store_id'];

            // Ambil parameter dari query string
            $status = isset($_GET['status']) ? trim($_GET['status']) : null;
            $search = isset($_GET['search']) ? trim($_GET['search']) : null;
            $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
            $limit = isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 8;
            $offset = ($page - 1) * $limit;

            // Panggil model
            $model = new OrderModel();
            $orders = $model->getOrdersByStore($pdo, $store_id, $status, $search, $limit, $offset);
            $total = $model->countOrdersByStore($pdo, $store_id, $status, $search);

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
            $code = http_response_code();
            if ($code === 200) {
                http_response_code(500);
            }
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
            // Validasi session & role
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki akses']);
                return;
            }

            if (!isset($_SESSION['store_id'])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Store ID tidak tersedia']);
                return;
            }

            $store_id = (int) $_SESSION['store_id'];
            $order_id = (int) $order_id;

            // Panggil model
            $model = new OrderModel();
            $details = $model->getOrderDetails($pdo, $order_id, $store_id);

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
            $code = http_response_code();
            if ($code === 200) {
                http_response_code(500);
            }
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
            // Validasi session & role
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki akses']);
                return;
            }

            if (!isset($_SESSION['store_id'])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Store ID tidak tersedia']);
                return;
            }

            $store_id = (int) $_SESSION['store_id'];
            $order_id = (int) $order_id;

            // Panggil model
            $model = new OrderModel();
            $success = $model->approveOrder($pdo, $order_id, $store_id);

            if ($success) {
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
            $code = http_response_code();
            if ($code === 200) {
                http_response_code(500);
            }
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
            // Validasi session & role
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki akses']);
                return;
            }

            if (!isset($_SESSION['store_id'])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Store ID tidak tersedia']);
                return;
            }

            $store_id = (int) $_SESSION['store_id'];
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
            $success = $model->rejectOrder($pdo, $order_id, $store_id, $reason);

            if ($success) {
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
            $code = http_response_code();
            if ($code === 200) {
                http_response_code(500);
            }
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
            // Validasi session & role
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki akses']);
                return;
            }

            if (!isset($_SESSION['store_id'])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Store ID tidak tersedia']);
                return;
            }

            $store_id = (int) $_SESSION['store_id'];
            $order_id = (int) $order_id;

            // Ambil delivery_time dari POST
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
                // Coba format tanpa jam
                $datetime = \DateTime::createFromFormat('Y-m-d', $delivery_time);
                if (!$datetime) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Format tanggal tidak valid (gunakan Y-m-d atau Y-m-d H:i:s)']);
                    return;
                }
                $delivery_time = $datetime->format('Y-m-d') . ' 23:59:59';
            }

            // Validasi delivery_time tidak di masa lalu
            if ($datetime < new \DateTime()) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Waktu pengiriman tidak boleh di masa lalu']);
                return;
            }

            // Panggil model
            $model = new OrderModel();
            $success = $model->setOrderDelivery($pdo, $order_id, $store_id, $delivery_time);

            if ($success) {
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
            $code = http_response_code();
            if ($code === 200) {
                http_response_code(500);
            }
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
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
            header('Location: /login');
            exit;
        }

        require_once __DIR__ . '/../../Views/seller/orders.php';
    }
}
?>
