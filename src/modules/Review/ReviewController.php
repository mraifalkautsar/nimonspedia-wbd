<?php
namespace Modules\Review;

use Core\Database;
use Core\JWTAuth;

class ReviewController {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function showReviewPage() {
        $user = $this->requireAuth();
        
        $orderId = $_GET['order_id'] ?? null;
        $productId = $_GET['product_id'] ?? null;

        if (!$orderId || !$productId) {
            header("Location: /orders");
            exit;
        }

        $sql = "SELECT p.product_name, p.main_image_path, o.status, s.store_name
                FROM products p 
                JOIN order_items oi ON p.product_id = oi.product_id
                JOIN orders o ON oi.order_id = o.order_id
                JOIN stores s ON p.store_id = s.store_id
                WHERE p.product_id = ? AND o.order_id = ? AND o.buyer_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId, $orderId, $user['user_id'] ?? $user['id']]);
        $data = $stmt->fetch();

        if (!$data || strtolower($data['status']) !== 'received') {
            echo "<script>alert('Pesanan tidak valid atau belum diterima!'); window.location.href='/orders';</script>";
            exit;
        }

        $check = $this->db->prepare("SELECT 1 FROM product_reviews WHERE order_id = ? AND product_id = ?");
        $check->execute([$orderId, $productId]);
        if ($check->fetch()) {
            echo "<script>alert('Anda sudah mengulas produk ini.'); window.location.href='/orders';</script>";
            exit;
        }

        require __DIR__ . '/../../Views/buyer/review-form.php'; 
    }

    public function submitReview() {
        $user = $this->requireAuth();
        
        $userId    = $user['user_id'] ?? $user['id'];
        $orderId   = $_POST['order_id'];
        $productId = $_POST['product_id'];
        $rating    = (int) $_POST['rating'];
        $comment   = trim($_POST['comment']);
        
        if (strlen($comment) > 500) $this->flashError("Review maksimal 500 karakter.");
        if ($rating < 1 || $rating > 5) $this->flashError("Rating harus 1-5 bintang.");

        try {
            $this->db->beginTransaction();

            $sqlInsert = "INSERT INTO product_reviews (product_id, user_id, order_id, rating, comment, created_at) 
                          VALUES (?, ?, ?, ?, ?, NOW()) RETURNING review_id";
            $stmt = $this->db->prepare($sqlInsert);
            $stmt->execute([$productId, $userId, $orderId, $rating, $comment]);
            $reviewId = $stmt->fetchColumn();

            if (!empty($_FILES['images']['name'][0])) {
                $files = $_FILES['images'];
                $count = count($files['name']);
                $uploadDir = __DIR__ . '/../../../public/uploads/reviews/'; 
                
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                $limit = min($count, 3); 
                for ($i = 0; $i < $limit; $i++) {
                    if ($files['error'][$i] === 0) {
                        $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                        $newName = 'review_' . $reviewId . '_' . $i . '.' . $ext;
                        $target = $uploadDir . $newName;
                        
                        if (move_uploaded_file($files['tmp_name'][$i], $target)) {
                            // Simpan path relatif public
                            $webPath = '/uploads/reviews/' . $newName;
                            $sqlImg = "INSERT INTO review_images (review_id, image_path) VALUES (?, ?)";
                            $this->db->prepare($sqlImg)->execute([$reviewId, $webPath]);
                        }
                    }
                }
            }
            
            $this->db->commit();
            echo "<script>alert('Ulasan berhasil dikirim!'); window.location.href='/orders';</script>";
            exit;

        } catch (\Exception $e) {
            $this->db->rollBack();
            $this->flashError("Terjadi kesalahan: " . $e->getMessage());
        }
    }

    public function replyReviewSeller() {
        $user = $this->requireAuth();
        
        $reviewId = $_POST['review_id'];
        $replyText = trim($_POST['reply_text']);
        $productId = $_POST['product_id'];

        $stmt = $this->db->prepare("
            SELECT s.store_id 
            FROM stores s 
            JOIN products p ON s.store_id = p.store_id
            JOIN product_reviews r ON p.product_id = r.product_id
            WHERE s.user_id = ? AND r.review_id = ?
        ");
        $stmt->execute([$user['user_id'], $reviewId]);
        
        if (!$stmt->fetch()) {
            $this->flashError("Anda tidak berhak membalas review ini.");
        }

        $check = $this->db->prepare("SELECT 1 FROM review_replies WHERE review_id = ? AND user_id = ?");
        $check->execute([$reviewId, $user['user_id']]);
        if ($check->fetch()) {
             $this->flashError("Anda sudah membalas review ini.");
        }

        $sql = "INSERT INTO review_replies (review_id, user_id, reply_text, created_at) VALUES (?, ?, ?, NOW())";
        $this->db->prepare($sql)->execute([$reviewId, $user['user_id'], $replyText]);

        header("Location: /seller/product/" . $productId);
        exit;
    }

    public function getAllReviewsAPI() { // TODO: Butuh admin JWT authentication
        error_log("DEBUG: getAllReviewsAPI called");
        error_log("DEBUG: HTTP_AUTHORIZATION => " . ($_SERVER['HTTP_AUTHORIZATION'] ?? ''));
        error_log("DEBUG: REDIRECT_HTTP_AUTHORIZATION => " . ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? ''));
        error_log("DEBUG: COOKIE admin_jwt => " . ($_COOKIE['admin_jwt'] ?? ''));
        $payload = $this->requireAdminApi();
        error_log("DEBUG: requireAdminApi returned: " . json_encode($payload));
        error_log("Sucessfully authenticated admin user: " . json_encode($payload));

        $page = $_GET['page'] ?? 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $sql = "SELECT r.review_id, r.rating, r.comment, r.is_hidden, r.created_at,
                           p.product_name, u.name as buyer_name, u.email as buyer_email,
                           
                           (SELECT reply_text FROM review_replies rr 
                            JOIN users u2 ON rr.user_id = u2.user_id 
                            WHERE rr.review_id = r.review_id AND u2.role = 'ADMIN' 
                            LIMIT 1) as admin_reply,
                            
                           (SELECT reply_text FROM review_replies rr 
                            JOIN users u2 ON rr.user_id = u2.user_id 
                            WHERE rr.review_id = r.review_id AND u2.role = 'SELLER' 
                            LIMIT 1) as seller_reply

                    FROM product_reviews r
                    JOIN products p ON r.product_id = p.product_id
                    JOIN users u ON r.user_id = u.user_id
                    ORDER BY r.created_at DESC
                    LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit, $offset]);
        $reviews = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $countStmt = $this->db->query("SELECT COUNT(*) FROM product_reviews");
        $total = $countStmt->fetchColumn();

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $reviews,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }

    public function toggleHideReviewAPI() { // TODO: Butuh admin JWT authentication
        $this->requireAdminApi();

        $input = json_decode(file_get_contents('php://input'), true);
        $reviewId = $input['review_id'] ?? null;

        if (!$reviewId) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Review ID required']);
            return;
        }

        $sql = "UPDATE product_reviews SET is_hidden = NOT is_hidden WHERE review_id = ?";
        $this->db->prepare($sql)->execute([$reviewId]);

        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Status review diperbarui']);
    }

    public function replyReviewAPI() { // TODO: Butuh admin JWT authentication
        // Require admin JWT and derive admin id from token
        $payload = $this->requireAdminApi();

        $input = json_decode(file_get_contents('php://input'), true);
        $reviewId = $input['review_id'] ?? null;
        $replyText = $input['reply_text'] ?? '';
        $adminUserId = $payload['user_id'] ?? $payload['id'] ?? $payload['sub'] ?? null;

        if (!$reviewId || empty($replyText) || !$adminUserId) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        $db = Database::getInstance();
        $roleCheck = $db->prepare("SELECT role FROM users WHERE user_id = ?");
        $roleCheck->execute([$adminUserId]);
        $user = $roleCheck->fetch();

        if (!$user || strtoupper($user['role']) !== 'ADMIN') {
            http_response_code(403); // Forbidden
            echo json_encode(['success' => false, 'message' => 'Unauthorized: User bukan Admin']);
            return;
        }

        $checkStmt = $db->prepare("SELECT reply_id FROM review_replies WHERE review_id = ? AND user_id = ?");
        $checkStmt->execute([$reviewId, $adminUserId]);
        
        if ($checkStmt->fetch()) {
            http_response_code(409); 
            echo json_encode(['success' => false, 'message' => 'Anda sudah membalas ulasan ini.']);
            return;
        }

        try {
            $sql = "INSERT INTO review_replies (review_id, user_id, reply_text, created_at) VALUES (?, ?, ?, NOW())";
            $db->prepare($sql)->execute([$reviewId, $adminUserId, $replyText]);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Balasan admin terkirim']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    private function requireAuth() { 
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
        return $_SESSION['user']; 
    }

    private function requireAdminApi() {
        error_log("Attempting to require admin API access");
        $payload = JWTAuth::requireAdminApi();
        return $payload;
    }

    private function flashError($msg) { 
        echo "<script>alert('" . addslashes($msg) . "'); window.history.back();</script>";
        exit;
    }
}