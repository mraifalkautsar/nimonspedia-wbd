<?php
namespace Modules\Seller;
use DashboardModel;
use PDO;

class DashboardController {

    public function showDashboardPage() {
        
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $pdo = \Core\Database::getInstance();
        
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
            header('Location: /login');
            exit;
        }

        if (!isset($_SESSION['store_id'])) {
            die('Store ID tidak tersedia. Silakan hubungi administrator.');
        }

        $store_id = (int) $_SESSION['store_id'];

        $model = new DashboardModel();
        $stats = $model->getStoreStats($store_id);
        $storeInfo = $model->getStoreInfo($store_id);

        require_once __DIR__ . '/../../Views/seller/dashboard.php';
    }
   
    /**
     * API: Ambil statistik dashboard
     * Route: GET /api/seller/dashboard/stats
     */
    public function handleGetStats() {
        $pdo = \Core\Database::getInstance();
        header('Content-Type: application/json');

        try {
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

            $model = new DashboardModel();
            $stats = $model->getStoreStats($store_id);

            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'data' => $stats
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
     * API: Update informasi toko
     * Route: POST /api/seller/store/update
     */
    public function handleUpdateStore() {
        $pdo = \Core\Database::getInstance();
        header('Content-Type: application/json');

        try {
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

            // Ambil data dari POST
            $data = [];

            if (isset($_POST['store_name'])) {
                $name = trim($_POST['store_name']);
                if (empty($name) || strlen($name) > 100) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Nama toko tidak valid (max 100 karakter)']);
                    return;
                }
                $data['store_name'] = $name;
            }

            if (isset($_POST['store_description'])) {
                $data['store_description'] = trim($_POST['store_description']);
            }

            // Upload logo jika ada
            if (isset($_FILES['store_logo']) && $_FILES['store_logo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['store_logo'];
                
                $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Terjadi masalah saat upload file']);
                    return;
                }
                if ($file['size'] > 2 * 1024 * 1024) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Ukuran file maksimal 2MB']);
                    return;
                }
                if (!in_array($file['type'], $allowed_types)) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Tipe file harus jpg, png, atau webp']);
                    return;
                }

                $target_dir = realpath(__DIR__ . '/../../../public') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
                if ($target_dir === false) {
                    $target_dir = __DIR__ . '/../../../public/uploads/';
                }
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0755, true);
                }

                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $file_name = uniqid('store_', true) . '.' . $ext;
                $target_file = rtrim($target_dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $file_name;

                if (!move_uploaded_file($file['tmp_name'], $target_file)) {
                    http_response_code(500);
                    echo json_encode(['status' => 'error', 'message' => 'Gagal upload file']);
                    return;
                }

                $data['store_logo_path'] = '/uploads/' . $file_name;
            }

            if (empty($data)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Tidak ada data untuk diupdate']);
                return;
            }

            $model = new DashboardModel();
            $success = $model->updateStoreInfo($store_id, $data);

            if ($success) {
                http_response_code(200);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Informasi toko berhasil diperbarui'
                ]);
            } else {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui informasi toko']);
            }

        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}
?>