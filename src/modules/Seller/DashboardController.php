<?php
namespace Modules\Seller;
use Modules\Seller\DashboardModel;
use PDO;

class DashboardController {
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

    public function showDashboardPage() {   

        $pdo = \Core\Database::getInstance();
        
        $store_id = $this->checkSellerSession($pdo);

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
        $store_id = $this->checkSellerSession($pdo);
        header('Content-Type: application/json');
        
        try {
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
        $store_id = $this->checkSellerSession($pdo);
        header('Content-Type: application/json');

        try {
            $data = [];

            if (isset($_POST['store_name'])) {
                $data['store_name'] = trim($_POST['store_name']);
            }

            if (isset($_POST['store_description'])) {
                $data['store_description'] = trim($_POST['store_description']);
            }

            if (isset($_FILES['store_logo']) && $_FILES['store_logo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['store_logo'];

                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                $maxSize = 2 * 1024 * 1024; // 2MB

                if ($file['error'] !== UPLOAD_ERR_OK) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Terjadi masalah saat upload file']);
                    return;
                }

                if (!in_array($file['type'], $allowedTypes)) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Tipe file harus jpg, png, atau webp']);
                    return;
                }

                if ($file['size'] > $maxSize) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Ukuran file maksimal 2MB']);
                    return;
                }

                $candidates = [];
                if (!empty($_SERVER['DOCUMENT_ROOT'])) {
                    $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR);
                }
                $candidates[] = realpath(__DIR__ . '/../../../public') ?: (__DIR__ . '/../../../public');
                $candidates[] = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'public';

                $uploadDir = null;
                foreach ($candidates as $base) {
                    $candidate = rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'stores';
                    if (is_dir($candidate) || @mkdir($candidate, 0755, true)) {
                        $uploadDir = $candidate;
                        break;
                    }
                }

                if ($uploadDir === null) {
                    $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'stores';
                    if (!is_dir($tmp) && !@mkdir($tmp, 0755, true)) {
                        http_response_code(500);
                        $err = error_get_last();
                        echo json_encode(['status' => 'error', 'message' => 'Gagal membuat direktori upload. ' . ($err['message'] ?? '')]);
                        return;
                    }
                    $uploadDir = $tmp;
                }

                if (!is_writable($uploadDir)) {
                    http_response_code(500);
                    echo json_encode(['status' => 'error', 'message' => 'Direktori upload tidak dapat ditulis oleh web server: ' . $uploadDir]);
                    return;
                }

                $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $filename = 'store_' . $store_id . '_' . time() . '.' . $extension; 
                $fullPath = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
                $logoPath = (strpos($uploadDir, DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR) !== false)
                    ? '/uploads/stores/' . $filename
                    : null;

                if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
                    http_response_code(500);
                    $err = error_get_last();
                    echo json_encode(['status' => 'error', 'message' => 'Gagal upload file. ' . ($err['message'] ?? '')]);
                    return;
                }

                if ($logoPath !== null) {
                    $data['store_logo_path'] = $logoPath;
                } else {
                    $data['store_logo_path'] = $fullPath;
                }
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

    public function exportPerformanceData() {
        $pdo = \Core\Database::getInstance();
        $store_id = $this->checkSellerSession($pdo);

        $model = new DashboardModel();
        $data = $model->getPerformanceData($store_id);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="Nimonspedia-Performance-Report-' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        fputcsv($output, [
            'ID Produk',
            'Nama Produk',
            'Harga Satuan',
            'Sisa Stok',
            'Total Unit Terjual',
            'Total Pendapatan / Produk'
        ]);

        foreach ($data as $row) {
            fputcsv($output, [
                $row['product_id'],
                $row['product_name'],
                $row['price'],
                $row['stock'],
                $row['total_units_sold'],
                $row['total_revenue_per_product'
            ]]);
        }

        fclose($output);
        exit;
    }
}
?>