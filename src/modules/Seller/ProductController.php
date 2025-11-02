<?php
namespace Modules\Seller;
use Modules\Seller\ProductModel;        
use PDO;

class ProductController {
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
     * API: Mengambil semua produk milik toko seller
     * Route: GET /api/seller/products
     */
    public function handleGetProducts() {
        $pdo = \Core\Database::getInstance();
        header('Content-Type: application/json');

        try {
            $store_id = $this->checkSellerSession($pdo);

            $filters = [
                'search' => isset($_GET['search']) ? trim($_GET['search']) : null,
                'category_id' => isset($_GET['category_id']) ? (int)$_GET['category_id'] : null,
                'sort_by' => isset($_GET['sort_by']) ? $_GET['sort_by'] : 'product_name',
                'sort_order' => isset($_GET['sort_order']) ? $_GET['sort_order'] : 'ASC'
            ];

            $model = new ProductModel();
            $products = $model->getAllByStore($store_id, $filters);

            // Kirim response sukses
            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'message' => 'Data produk berhasil diambil',
                'data' => $products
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
     * API: Update produk
     * Route: POST/PUT /api/seller/product/update/{id}
     */
    public function handleUpdateProduct($product_id) {
        $pdo = \Core\Database::getInstance();
        header('Content-Type: application/json');
        $pdo->beginTransaction();
        try {
            $store_id = $this->checkSellerSession($pdo);
            $product_id = (int) $product_id;

            // Verifikasi bahwa produk ini milik toko seller
            $verify_sql = "SELECT product_id FROM products WHERE product_id = ? AND store_id = ? AND deleted_at IS NULL";
            $verify_stmt = $pdo->prepare($verify_sql);
            $verify_stmt->execute([$product_id, $store_id]);
            
            if (!$verify_stmt->fetch()) {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan']);
                return;
            }

            // Ambil data dari form
            $data = [];
            
            if (isset($_POST['product_name'])) { $data['name'] = trim($_POST['product_name']); }
            if (isset($_POST['description'])) { $data['description'] = trim($_POST['description']); }
            if (isset($_POST['price'])) { $data['price'] = (int) $_POST['price']; }
            if (isset($_POST['stock'])) { $data['stock'] = (int) $_POST['stock']; }
            $category_ids = isset($_POST['category_ids']) && is_array($_POST['category_ids']) ? $_POST['category_ids'] : [];

            if (empty($category_ids)) {
                 throw new \Exception('Minimal satu kategori wajib dipilih.');
            }   
            // Proses upload gambar jika ada
            if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['main_image'];
                // Validasi file
                $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Terjadi masalah saat upload file.']);
                    return;
                }
                if ($file['size'] > 2 * 1024 * 1024) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Ukuran file maksimal 2MB.']);
                    return;
                }
                if (!in_array($file['type'], $allowed_types)) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Tipe file harus jpg, png, atau webp.']);
                    return;
                }
                $candidates = [];
                if (!empty($_SERVER['DOCUMENT_ROOT'])) {
                    $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR);
                }
                $candidates[] = realpath(__DIR__ . '/../../../public') ?: (__DIR__ . '/../../../public');
                $candidates[] = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'public';

                $uploadDir = null;
                $debugInfo = [];

                foreach ($candidates as $base) {
                    $candidate = rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'images';;
                    
                    $debugInfo[] = [
                        'base' => $base,
                        'candidate' => $candidate,
                        'base_exists' => file_exists($base),
                        'base_is_dir' => is_dir($base),
                        'candidate_exists' => file_exists($candidate),
                        'candidate_is_dir' => is_dir($candidate),
                        'base_writable' => is_writable($base)
                    ];
                    
                    if (is_dir($candidate) || @mkdir($candidate, 0755, true)) {
                        $uploadDir = $candidate;
                        break;
                    }
                }

                if ($uploadDir === null) {
                    http_response_code(500);
                    echo json_encode([
                        'status' => 'error', 
                        'message' => 'Gagal menemukan atau membuat direktori upload.',
                        'debug' => [
                            'attempts' => $debugInfo,
                            'current_dir' => __DIR__,
                            'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'not set'
                        ]
                    ]);
                    return;
                }

                if (!is_writable($uploadDir)) {
                    http_response_code(500);
                    echo json_encode([
                        'status' => 'error', 
                        'message' => 'Direktori upload tidak dapat ditulis: ' . $uploadDir,
                        'debug' => [
                            'permissions' => substr(sprintf('%o', fileperms($uploadDir)), -4)
                        ]
                    ]);
                    return;
                }

                $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $filename = 'prod_' . $store_id . '_' . time() . '.' . $extension;
                $fullPath = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;

                if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
                    http_response_code(500);
                    $err = error_get_last();
                    echo json_encode(['status' => 'error', 'message' => 'Gagal upload file. ' . ($err['message'] ?? '')]);
                    return;
                }
                $data['image_path'] = '/uploads/images/' . $filename;
                // $image_path_for_db = '/public/uploads/images/' . $filename;
            }

            $model = new ProductModel();
            $model->update($product_id, $data, $category_ids);

            $pdo->commit(); 

            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Produk berhasil diperbarui']);
        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack(); // Batal
            }
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * API: Soft delete produk
     * Route: DELETE /api/seller/product/delete/{id}
     */
    public function handleDeleteProduct($product_id) {
        $pdo = \Core\Database::getInstance();
        header('Content-Type: application/json');

        try {
            $store_id = $this->checkSellerSession($pdo);
            $product_id = (int) $product_id;

            $verify_sql = "SELECT product_id FROM products WHERE product_id = ? AND store_id = ? AND deleted_at IS NULL";
            $verify_stmt = $pdo->prepare($verify_sql);
            $verify_stmt->execute([$product_id, $store_id]);
            
            if (!$verify_stmt->fetch()) {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan']);
                return;
            }

            $model = new ProductModel();
            $success = $model->softDelete($product_id);

            if ($success) {
                http_response_code(200);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Produk berhasil dihapus'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal menghapus produk'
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
     * FUNGSI UNTUK HALAMAN: Menampilkan halaman daftar produk
     * Route: /seller/products
     */
    public function showProductsPage() {
        $pdo = \Core\Database::getInstance();
        $this->checkSellerSession($pdo);
        // $categories_query = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
        // $categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../../Views/seller/products.php';
    }

    /**
     * FUNGSI UNTUK HALAMAN: Menampilkan halaman edit produk
     * Route: /seller/product/edit/{id}
     */
    public function showEditPage($product_id) {
        $pdo = \Core\Database::getInstance();
        $store_id = $this->checkSellerSession($pdo);
        $product_id = (int) $product_id;
        $prod_stmt = $pdo->prepare("
            SELECT * FROM products
            WHERE product_id = ? AND store_id = ? AND deleted_at IS NULL
        ");
        $prod_stmt->execute([$product_id, $store_id]);
        $product = $prod_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            header('Location: /seller/products');
            exit;
        }

        $categories_query = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
        $categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);
        $current_cat_stmt = $pdo->prepare("SELECT category_id FROM category_item WHERE product_id = ?");
        $current_cat_stmt->execute([$product_id]);
        $current_category_ids = $current_cat_stmt->fetchAll(PDO::FETCH_COLUMN, 0);

        require_once __DIR__ . '/../../Views/seller/editProduct.php';
    }

    /**
     * FUNGSI UNTUK API: Menangani permintaan API untuk menambah produk baru.
     * Dipanggil oleh Router dari '/api/seller/product/add'.
     */
    public function handleCreateProduct() {
        header('Content-Type: application/json');
        $pdo = \Core\Database::getInstance();
        $pdo->beginTransaction();
        try {
            $store_id = $this->checkSellerSession($pdo);

            // validasi data
            $name = isset($_POST['product_name']) ? trim($_POST['product_name']) : null;
            $description = isset($_POST['description']) ? trim($_POST['description']) : null;
            $price = isset($_POST['price']) ? (int)$_POST['price'] : null;
            $stock = isset($_POST['stock']) ? (int)$_POST['stock'] : null;
            $category_ids = isset($_POST['category_ids']) && is_array($_POST['category_ids']) ? $_POST['category_ids'] : [];

            // Validasi server-side
            if (empty($name) || $price < 1000 || $stock < 0) {
                 throw new \Exception('Data produk tidak valid.');
            }
            if (empty($category_ids)) {
                 throw new \Exception('Minimal satu kategori wajib dipilih.');
            }
            if (empty($_FILES['main_image']) || $_FILES['main_image']['error'] === UPLOAD_ERR_NO_FILE) {
                throw new \Exception('Foto produk wajib diisi.');
            }

            // upload file
            $file = $_FILES['main_image'];
            // Validasi file
            $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new \Exception('Terjadi masalah saat upload file.');
            }
            if ($file['size'] > 2 * 1024 * 1024) { // 2MB
                throw new \Exception('Ukuran file maksimal 2MB.');
            }
            if (!in_array($file['type'], $allowed_types)) {
                throw new \Exception('Tipe file harus jpg, png, atau webp.');
            }

            $candidates = [];
            if (!empty($_SERVER['DOCUMENT_ROOT'])) {
                $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR);
            }
            $candidates[] = realpath(__DIR__ . '/../../../public') ?: (__DIR__ . '/../../../public');
            $candidates[] = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'public';

            $uploadDir = null;

            foreach ($candidates as $base) {
                $candidate = rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'images';;
                if (is_dir($candidate) || @mkdir($candidate, 0755, true)) {
                    $uploadDir = $candidate;
                    break;
                }
            }

            if ($uploadDir === null || !is_writable($uploadDir)) {
                 throw new \Exception('Gagal menemukan atau membuat direktori upload yang dapat ditulis.');
            }

            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $file_name = uniqid('prod_') . '.' . $extension; // 'true' dihapus
            
            $target_file = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $file_name;

            if (!move_uploaded_file($file['tmp_name'], $target_file)) {
                 throw new \Exception('Gagal memindahkan file yang diupload. Cek perizinan folder.');
            }
            $image_path_for_db = '/uploads/images/' . $file_name;

            $model = new ProductModel();
            $new_product_id = $model->create(
                $store_id, $name, $description, $price, $stock, $image_path_for_db, $category_ids
            );

            $pdo->commit(); 

            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Produk berhasil ditambahkan!', 'data' => ['product_id' => $new_product_id]]);

        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack(); // Batalkan jika ada error
            }
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * FUNGSI UNTUK HALAMAN: Menampilkan halaman HTML 'createProduct.php'.
     * Dipanggil oleh Router dari '/seller/product/add'.
     */
    public function showAddPage() {
        $pdo = \Core\Database::getInstance();
        $this->checkSellerSession($pdo);
        $categories_query = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
        $categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../../Views/seller/add-product.php';
    }
}
?>