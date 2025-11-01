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

            // Panggil model untuk mengambil semua produk
            $model = new ProductModel();
            $products = $model->getAllByStore($store_id);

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
            
            if (isset($_POST['product_name'])) {
                $name = trim($_POST['product_name']);
                if (empty($name) || strlen($name) > 200) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Nama produk tidak valid']);
                    return;
                }
                $data['name'] = $name;
            }

            if (isset($_POST['description'])) {
                $data['description'] = trim($_POST['description']);
            }

            if (isset($_POST['price'])) {
                $price = (int) $_POST['price'];
                if ($price < 1000) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Harga minimal Rp 1000']);
                    return;
                }
                $data['price'] = $price;
            }

            if (isset($_POST['stock'])) {
                $stock = (int) $_POST['stock'];
                if ($stock < 0) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Stok minimal 0']);
                    return;
                }
                $data['stock'] = $stock;
            }

            if (isset($_POST['category_id'])) {
                $category_id = (int) $_POST['category_id'];
                if ($category_id <= 0) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Kategori tidak valid']);
                    return;
                }
                $data['category_id'] = $category_id;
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
                    $candidate = rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads';
                    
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

                $image_path_for_db = '/uploads/' . $filename;
            }

            $model = new ProductModel();
            $model->update($product_id, $data);

            // Kirim response sukses
            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'message' => 'Produk berhasil diperbarui',
                'data' => ['product_id' => $product_id]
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

        $prod_stmt = $pdo->prepare("
            SELECT p.*, c.category_id
            FROM products p
            LEFT JOIN product_categories c ON p.product_id = c.product_id
            WHERE p.product_id = ? AND p.store_id = ? AND p.deleted_at IS NULL
            LIMIT 1
        ");
        $prod_stmt->execute([$product_id, $store_id]);
        $product = $prod_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            header('Location: /seller/products');
            exit;
        }

        $categories_query = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
        $categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../../Views/seller/editProduct.php';
    }

    /**
     * FUNGSI UNTUK API: Menangani permintaan API untuk menambah produk baru.
     * Dipanggil oleh Router dari '/api/seller/product/add'.
     */
    public function handleCreateProduct() {
        header('Content-Type: application/json');
        $pdo = \Core\Database::getInstance();
        try {
            $store_id = $this->checkSellerSession($pdo);

            // validasi data
            $name = isset($_POST['product_name']) ? trim($_POST['product_name']) : null;
            $description = isset($_POST['description']) ? trim($_POST['description']) : null;
            $price = isset($_POST['price']) ? (int)$_POST['price'] : null;
            $stock = isset($_POST['stock']) ? (int)$_POST['stock'] : null;
            $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : null;

            // Validasi server-side
            if (empty($name) || strlen($name) > 200) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Nama produk tidak valid.']);
                return;
            }
            if (!is_int($price) || $price < 1000) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Harga minimal Rp 1000.']);
                return;
            }
            if (!is_int($stock) || $stock < 0) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Stok minimal 0.']);
                return;
            }
            if (!is_int($category_id) || $category_id <= 0) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Kategori tidak valid.']);
                return;
            }

            if (empty($_FILES['main_image']) || !is_array($_FILES['main_image']) || $_FILES['main_image']['error'] === UPLOAD_ERR_NO_FILE) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Foto produk wajib diisi.']);
                return;
            }

            // upload file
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
                $candidate = rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads';
                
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

            // Path yang disimpan pada DB relatif ke public
            $image_path_for_db = '/uploads/' . $filename;

            
            $model = new ProductModel();
            $new_product_id = $model->create(
                $store_id, $name, $description, $price, $stock, $image_path_for_db, $category_id
            );

            // balasan sukses
            http_response_code(201);
            echo json_encode([
                'status' => 'success',
                'message' => 'Produk berhasil ditambahkan!',
                'data' => ['product_id' => $new_product_id]
            ]);

        } catch (\Exception $e) {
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