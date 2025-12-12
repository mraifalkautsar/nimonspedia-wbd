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
            $pdo->beginTransaction();
            date_default_timezone_set('Asia/Jakarta');
            $currentTime = date('Y-m-d H:i:s');
            
            $sqlScheduled = "
                SELECT a.* FROM auctions a
                JOIN products p ON a.product_id = p.product_id
                WHERE p.store_id = :sid AND a.status = 'scheduled' AND a.start_time <= :now
                FOR UPDATE
            ";
            $stmtSch = $pdo->prepare($sqlScheduled);
            $stmtSch->execute([':sid' => $store_id, ':now' => $currentTime]);
            $dueAuctions = $stmtSch->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($dueAuctions)) {
                $sqlFindActive = "
                    SELECT a.*, p.product_name, p.store_id 
                    FROM auctions a
                    JOIN products p ON a.product_id = p.product_id
                    WHERE p.store_id = :sid AND a.status = 'active'
                    FOR UPDATE
                ";
                $stmtActive = $pdo->prepare($sqlFindActive);
                $stmtActive->execute([':sid' => $store_id]);
                $activeAuctions = $stmtActive->fetchAll(PDO::FETCH_ASSOC);

                foreach ($activeAuctions as $actAuc) {
                    $pdo->prepare("UPDATE auctions SET status = 'ended', end_time = NOW() WHERE auction_id = ?")
                        ->execute([$actAuc['auction_id']]);
                    
                    if (!empty($actAuc['winner_id'])) {
                        $this->createOrderFromAuction($pdo, $actAuc);
                    }
                }

                foreach ($dueAuctions as $dueAuc) {
                    $pdo->prepare("UPDATE auctions SET status = 'active' WHERE auction_id = ?")
                        ->execute([$dueAuc['auction_id']]);
                }
            }
            $sqlFindEnded = "
                SELECT a.*, p.product_name, p.main_image_path, p.store_id 
                FROM auctions a
                JOIN products p ON a.product_id = p.product_id
                WHERE p.store_id = :sid 
                AND a.status = 'active' 
                AND a.end_time <= :now 
                FOR UPDATE
            ";
            $stmtFind = $pdo->prepare($sqlFindEnded);
            $stmtFind->execute([':sid' => $store_id, ':now' => $currentTime]);
            $endedAuctions = $stmtFind->fetchAll(PDO::FETCH_ASSOC);

            foreach ($endedAuctions as $auction) {
                $pdo->prepare("UPDATE auctions SET status = 'ended' WHERE auction_id = ?")
                    ->execute([$auction['auction_id']]);

                if (!empty($auction['winner_id'])) {
                    $this->createOrderFromAuction($pdo, $auction);
                }
            }
            $pdo->commit();

            // 1. Ambil Produk
            $model = new ProductModel();
            $products = $model->getAllByStore($store_id, $_GET);

            // 2. Cek Global Active Auction
            $stmtGlobal = $pdo->prepare("
                SELECT COUNT(*) FROM auctions a
                JOIN products p ON a.product_id = p.product_id
                WHERE p.store_id = ? AND a.status = 'active' AND a.end_time > NOW()
            ");
            $stmtGlobal->execute([$store_id]);
            $sellerHasActiveAuction = ($stmtGlobal->fetchColumn() > 0);

            $stmtCheck = $pdo->prepare("
                SELECT status, starting_price, current_price FROM auctions 
                WHERE product_id = ? AND status IN ('active', 'scheduled') LIMIT 1
            ");

            foreach ($products as &$product) {
                $product['auction_status'] = null;
                $product['auction_has_bid'] = false;

                if (!isset($product['type'])) $product['type'] = 'regular';

                $stmtCheck->execute([$product['product_id']]);
                $auc = $stmtCheck->fetch(PDO::FETCH_ASSOC);

                if ($auc) {
                    $product['auction_status'] = $auc['status'];
                    $product['type'] = 'auction';
                    
                    if ($auc['current_price'] > $auc['starting_price']) {
                        $product['auction_has_bid'] = true;
                    }
                    $product['auction_can_cancel'] = true; 
                }
            }
            unset($product);

            echo json_encode([
                'status' => 'success',
                'data' => $products,
                'meta' => [ 'seller_has_active_auction' => $sellerHasActiveAuction ]
            ]);

        } catch (\Exception $e) { 
            if ($pdo->inTransaction()) $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    private function createOrderFromAuction(PDO $pdo, $auction) {
        $orderId = 'ORD-AUC-' . strtoupper(uniqid());
        
        $sqlOrder = "INSERT INTO orders (order_id, buyer_id, store_id, total_price, status, created_at) 
                     VALUES (?, ?, ?, ?, 'approved', NOW())";
        $pdo->prepare($sqlOrder)->execute([
            $orderId, 
            $auction['winner_id'], 
            $auction['store_id'], 
            $auction['current_price'] 
        ]);
        $sqlItem = "INSERT INTO order_items (order_id, product_id, quantity, price_at_order) 
                    VALUES (?, ?, ?, ?)";
        $pdo->prepare($sqlItem)->execute([
            $orderId,
            $auction['product_id'],
            $auction['quantity'],
            $auction['current_price']
        ]);
        $pdo->prepare("UPDATE products SET stock = GREATEST(0, stock - ?) WHERE product_id = ?")
            ->execute([$auction['quantity'], $auction['product_id']]);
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

            $verify_sql = "SELECT product_id FROM products WHERE product_id = ? AND store_id = ? AND deleted_at IS NULL";
            $verify_stmt = $pdo->prepare($verify_sql);
            $verify_stmt->execute([$product_id, $store_id]);
            
            if (!$verify_stmt->fetch()) {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan']);
                return;
            }

            $sqlCheckAuction = "SELECT 1 FROM auctions WHERE product_id = ? AND status IN ('active', 'scheduled')";
            $stmtCheck = $pdo->prepare($sqlCheckAuction);
            $stmtCheck->execute([$product_id]);
            
            if ($stmtCheck->fetch()) {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Produk sedang dilelang, tidak dapat diedit!']);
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
            $sqlCheckAuction = "SELECT 1 FROM auctions WHERE product_id = ? AND status IN ('active', 'scheduled')";
            $stmtCheck = $pdo->prepare($sqlCheckAuction);
            $stmtCheck->execute([$product_id]);
            
            if ($stmtCheck->fetch()) {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'Produk sedang dilelang, tidak dapat dihapus!']);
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

    public function showAddAuctionPage() {
        $pdo = \Core\Database::getInstance();
        $store_id = $this->checkSellerSession($pdo);
        
        if (!isset($_GET['product_id'])) {
            header('Location: /seller/products'); exit;
        }
        
        $product_id = (int)$_GET['product_id'];
        $stmt = $pdo->prepare("SELECT product_id, product_name, main_image_path, stock, price FROM products WHERE product_id = ? AND store_id = ?");
        $stmt->execute([$product_id, $store_id]);
        $product = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$product) { header('Location: /seller/products'); exit; }

        require_once __DIR__ . '/../../Views/seller/add-auction.php'; 
    }

    public function handleCreateAuction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $pdo = \Core\Database::getInstance();
        $storeId = $this->checkSellerSession($pdo);
        
        $productId = $_POST['product_id'];
        $qty = $_POST['quantity'];
        $startPrice = $_POST['starting_price'];
        $minInc = $_POST['min_increment'];
        $startTimeInput = $_POST['start_time'];
        // $endTimeInput = $_POST['end_time'];

        try {
            $pdo->beginTransaction();
            $startTimestamp = strtotime($startTimeInput);
            $currentTimestamp = time();
            if ($startTimestamp < $currentTimestamp - 60) { // Toleransi 1 menit
                throw new \Exception("Waktu mulai tidak boleh di masa lalu.");
            }

            $startMinute = date('Y-m-d H:i:00', $startTimestamp);
            $endMinute   = date('Y-m-d H:i:59', $startTimestamp);
            $sqlCheckOverlap = "
                SELECT COUNT(*) FROM auctions a
                JOIN products p ON a.product_id = p.product_id
                WHERE p.store_id = :storeId 
                AND a.status IN ('active', 'scheduled')
                AND (
                    (a.start_time BETWEEN :startMin AND :endMin)
                )
            ";
            $stmtCheck = $pdo->prepare($sqlCheckOverlap);
            $stmtCheck->execute([
                ':storeId' => $storeId,
                ':startMin' => $startMinute,
                ':endMin'   => $endMinute
            ]);
            
            if ($stmtCheck->fetchColumn() > 0) {
                throw new \Exception("Anda sudah memiliki lelang terjadwal di waktu tersebut. Silakan pilih waktu lain.");
            }

            $status = ($startTimestamp <= $currentTimestamp) ? 'active' : 'scheduled';
            if ($status === 'active') {
                $pdo->prepare("UPDATE auctions SET status = 'ended', end_time = NOW() WHERE status = 'active' AND auction_id IN (SELECT auction_id FROM auctions a JOIN products p ON a.product_id=p.product_id WHERE p.store_id = ?)")->execute([$storeId]);
            }

            // $sqlProduct = "UPDATE products 
            //                SET stock = :qty, type = 'auction', updated_at = NOW() 
            //                WHERE product_id = :pid AND store_id = :storeId";
            // $stmt1 = $pdo->prepare($sqlProduct);
            // $stmt1->execute([':qty' => $qty, ':pid' => $productId, ':storeId' => $storeId]);

            // $stmtClose = $pdo->prepare("UPDATE auctions SET status = 'cancelled' WHERE product_id = ? AND status IN ('active', 'scheduled')");
            // $stmtClose->execute([$productId]);
            $sqlAuction = "INSERT INTO auctions (product_id, quantity, starting_price, current_price, min_increment, start_time, end_time, status) 
                           VALUES (:pid, :qty, :price, :price, :inc, :start, NULL, :status)";
            
            $pdo->prepare($sqlAuction)->execute([
                ':pid' => $productId, ':qty' => $qty, ':price' => $startPrice, 
                ':inc' => $minInc, ':start' => $startTimeInput, ':status' => $status     
            ]);

            $pdo->commit();

            $nodeUrl = $_ENV['SOCKET_URL'] ?? 'http://nimonspedia-node:3000';
            $triggerUrl = $nodeUrl . '/internal/trigger-scheduler';

            try {
                $ch = curl_init($triggerUrl);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 2);
                curl_exec($ch);
                curl_close($ch);
            } catch (\Exception $e) {
                error_log("Failed to trigger scheduler: " . $e->getMessage());
            }

            header('Location: /seller/products?status=auction_created');
            exit;

        } catch (\Exception $e) {
            $pdo->rollBack();
            die("Gagal: " . $e->getMessage()    );
        }
    }

    public function handleCancelAuction() {
        $pdo = \Core\Database::getInstance();
        header('Content-Type: application/json');
        
        try {
            $storeId = $this->checkSellerSession($pdo);
            $productId = $_POST['product_id'] ?? null;

            if (!$productId) throw new \Exception("Product ID required");

            $pdo->beginTransaction();

            $sql = "SELECT * FROM auctions WHERE product_id = ? AND status IN ('active', 'scheduled') FOR UPDATE";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$productId]);
            $auction = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$auction) {
                throw new \Exception("Lelang aktif tidak ditemukan.");
            }

            $hasBidder = ($auction['current_price'] > $auction['starting_price'] || !empty($auction['winner_id']));

            if ($hasBidder) {
                $stmtFinish = $pdo->prepare("UPDATE auctions SET status = 'ended    ', end_time = NOW() WHERE auction_id = ?");
                $stmtFinish->execute([$auction['auction_id']]);
                
                $this->createOrderFromAuction($pdo, $auction);
                
                $msg = "Lelang dihentikan. Pemenang telah ditentukan dan pesanan dibuat.";
            } else {
                $stmtCancel = $pdo->prepare("UPDATE auctions SET status = 'cancelled', end_time = NOW() WHERE auction_id = ?");
                $stmtCancel->execute([$auction['auction_id']]);
                
                $msg = "Lelang berhasil dibatalkan (Belum ada penawar).";
            }

            $pdo->commit();
            echo json_encode(['status' => 'success', 'message' => $msg]);

        } catch (\Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function showProductDetail($product_id) {
        $pdo = \Core\Database::getInstance();
        $store_id = $this->checkSellerSession($pdo);
        $product_id = (int) $product_id;

        $stmt = $pdo->prepare("
            SELECT p.*, c.name as category_name 
            FROM products p
            LEFT JOIN category_item ci ON p.product_id = ci.product_id
            LEFT JOIN categories c ON ci.category_id = c.category_id
            WHERE p.product_id = ? AND p.store_id = ? AND p.deleted_at IS NULL
        ");
        $stmt->execute([$product_id, $store_id]);
        $product = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$product) {
            header('Location: /seller/products');
            exit;
        }

        $sqlReviews = "
            SELECT 
                r.*, 
                u.name as user_name, 
                u.email as user_email,
                rr.reply_text,
                rr.created_at as reply_at
            FROM product_reviews r
            JOIN users u ON r.user_id = u.user_id
            LEFT JOIN review_replies rr ON r.review_id = rr.review_id
            WHERE r.product_id = ? AND r.is_hidden = FALSE
            ORDER BY r.created_at DESC
        ";
        $stmtRev = $pdo->prepare($sqlReviews);
        $stmtRev->execute([$product_id]);
        $reviews = $stmtRev->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../../Views/seller/product-detail.php';
    }
}
?>