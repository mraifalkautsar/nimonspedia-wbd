<?php
namespace Modules\Seller;
use ProductModel;
use PDO;

class ProductController {

    /**
     * API: Mengambil semua produk milik toko seller
     * Route: GET /api/seller/products
     */
    public function handleGetProducts() {
        $pdo = \Core\Database::getInstance();
        header('Content-Type: application/json');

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

            // Ambil store_id dari session
            if (!isset($_SESSION['store_id'])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Store ID tidak tersedia']);
                return;
            }

            $store_id = (int) $_SESSION['store_id'];

            // Panggil model untuk mengambil semua produk
            $model = new ProductModel();
            $products = $model->getAllByStore($pdo, $store_id);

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

                // Upload file
                $target_dir = realpath(__DIR__ . '/../../public') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
                if ($target_dir === false) {
                    $target_dir = __DIR__ . '/../../public/uploads/';
                }
                if (!is_dir($target_dir)) {
                    if (!mkdir($target_dir, 0755, true) && !is_dir($target_dir)) {
                        http_response_code(500);
                        echo json_encode(['status' => 'error', 'message' => 'Gagal membuat direktori upload']);
                        return;
                    }
                }

                $original_name = isset($file['name']) ? $file['name'] : 'upload';
                $ext = pathinfo($original_name, PATHINFO_EXTENSION);
                $file_name = uniqid('prod_', true) . '.' . ($ext ?: 'bin');
                $target_file = rtrim($target_dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $file_name;

                if (!move_uploaded_file($file['tmp_name'], $target_file)) {
                    http_response_code(500);
                    echo json_encode(['status' => 'error', 'message' => 'Gagal meng-upload file']);
                    return;
                }

                $data['image_path'] = '/uploads/' . $file_name;
            }

            // Panggil model untuk update
            $model = new ProductModel();
            $model->update($pdo, $product_id, $data);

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

            // Panggil model untuk soft delete
            $model = new ProductModel();
            $success = $model->softDelete($pdo, $product_id);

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
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $pdo = \Core\Database::getInstance();
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
            header('Location: /login');
            exit;
        }
        $categories_query = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
        $categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../../Views/seller/products.php';
    }

    /**
     * FUNGSI UNTUK HALAMAN: Menampilkan halaman edit produk
     * Route: /seller/product/edit/{id}
     */
    public function showEditPage($product_id) {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
            header('Location: /login');
            exit;
        }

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
            // validasi session dna role
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
                http_response_code(403); // Forbidden
                echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki akses']);
                return;
            }

            // Ambil store_id dari session (diperlukan agar produk tersimpan ke toko yang benar)
            if (isset($_SESSION['store_id'])) {
                $store_id = (int) $_SESSION['store_id'];
            } else {
                // fallback: jika tidak ada di session, kembalikan error
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Store ID tidak tersedia di session']);
                return;
            }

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

            // Tentukan lokasi penyimpanan (sesuai Nginx root di 'public')
            $target_dir = realpath(__DIR__ . '/../../public') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
            if ($target_dir === false) {
                // fallback jika realpath gagal
                $target_dir = __DIR__ . '/../../public/uploads/';
            }
            if (!is_dir($target_dir)) {
                if (!mkdir($target_dir, 0755, true) && !is_dir($target_dir)) {
                    http_response_code(500);
                    echo json_encode(['status' => 'error', 'message' => 'Gagal membuat direktori upload.']);
                    return;
                }
            }

            // sanitize filename and build target
            $original_name = isset($file['name']) ? $file['name'] : 'upload';
            $ext = pathinfo($original_name, PATHINFO_EXTENSION);
            $file_name = uniqid('prod_', true) . '.' . ($ext ?: 'bin');
            $target_file = rtrim($target_dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $file_name;

            if (!move_uploaded_file($file['tmp_name'], $target_file)) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Gagal meng-upload file.']);
                return;
            }

            // Path yang disimpan pada DB relatif ke public
            $image_path_for_db = '/uploads/' . $file_name;
            
            // panggil model untuk menyimpan
            $model = new ProductModel();
            $new_product_id = $model->create(
                $pdo, $store_id, $name, $description, $price, $stock, $image_path_for_db, $category_id
            );

            // balasan sukses
            http_response_code(201);
            echo json_encode([
                'status' => 'success',
                'message' => 'Produk berhasil ditambahkan!',
                'data' => ['product_id' => $new_product_id]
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
     * FUNGSI UNTUK HALAMAN: Menampilkan halaman HTML 'createProduct.php'.
     * Dipanggil oleh Router dari '/seller/product/add'.
     */
    public function showAddPage() {
        $pdo = \Core\Database::getInstance();
        // memastikan session aktif dan user adalah SELLER
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'SELLER') {
            header('Location: /login');
            exit;
        }
        $categories_query = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
        $categories = $categories_query->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../../Views/seller/add-product.php';
    }
}
?>