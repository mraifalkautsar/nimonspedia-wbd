<?php
namespace Modules\Order;

use Core\FeatureFlags;
use Core\Database;
use Core\NotificationService;
class OrderController
{
    private const VIEWS_PATH = __DIR__ . "/../../Views/";

    public function __construct() {}

    private function render(string $viewFile, array $vars = []): void
    {
        $viewPath = self::VIEWS_PATH . ltrim($viewFile, "/");
        if (!file_exists($viewPath)) {
            http_response_code(500);
            require self::VIEWS_PATH . "errors/500.php";
            exit();
        }
        extract($vars, EXTR_SKIP);
        require $viewPath;
    }

    public function showCheckoutPage()
    {
        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            header("Location: /login");
            exit();
        }

        // Feature flag check: Render disabled page if checkout is disabled
        try {
            FeatureFlags::requireFeature(
                $_SESSION["user"]["user_id"],
                "checkout_enabled",
            );
        } catch (\Exception $e) {
            http_response_code(403);
            $this->render("errors/feature_disabled.php", [
                "featureName" => "Checkout",
                "reason" => $e->getMessage(),
            ]);
            exit();
        }

        $this->render("buyer/checkout.php");
    }

    public function getCheckoutData()
    {
        header("Content-Type: application/json");

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required.",
            ]);
            return;
        }

        // Feature flag check: checkout_enabled
        try {
            FeatureFlags::requireFeature(
                $_SESSION["user"]["user_id"],
                "checkout_enabled",
            );
        } catch (\Exception $e) {
            http_response_code(403);
            echo json_encode([
                "success" => false,
                "error" => $e->getMessage(),
                "feature_disabled" => true,
                "feature_name" => "checkout_enabled",
            ]);
            return;
        }

        try {
            $buyerId = $_SESSION["user"]["user_id"];

            $cartItems = \Modules\Cart\CartItem::getByBuyerIdGroupedByStore(
                $buyerId,
            );

            if (empty($cartItems)) {
                echo json_encode([
                    "success" => false,
                    "error" => "Your cart is empty",
                ]);
                return;
            }

            $grandTotal = 0;
            foreach ($cartItems as $store) {
                $grandTotal += $store["subtotal"];
            }

            $pdo = \Core\Database::getInstance();
            $stmt = $pdo->prepare(
                "SELECT name, email, address, balance FROM users WHERE user_id = :user_id",
            );
            $stmt->execute(["user_id" => $buyerId]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$user) {
                echo json_encode([
                    "success" => false,
                    "error" => "User data not found",
                ]);
                return;
            }

            echo json_encode([
                "success" => true,
                "user" => [
                    "name" => $user["name"] ?? "",
                    "email" => $user["email"] ?? "",
                    "address" => $user["address"] ?? "",
                    "balance" => (int) ($user["balance"] ?? 0),
                ],
                "cart" => [
                    "stores" => $cartItems,
                    "grand_total" => $grandTotal,
                ],
                "csrf_token" => bin2hex(random_bytes(32)),
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Failed to load checkout data: " . $e->getMessage(),
            ]);
        }
    }

    public function showOrdersPage()
    {
        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            header("Location: /login");
            exit();
        }

        $this->render("buyer/orders.php");
    }

    public function getOrders()
    {
        header("Content-Type: application/json");

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required",
            ]);
            return;
        }

        try {
            $buyerId = $_SESSION["user"]["user_id"];
            $page = (int) ($_GET["page"] ?? 1);
            $status = $_GET["status"] ?? "all";
            $sort = $_GET["sort"] ?? "date_desc";

            $limit = 10;
            $offset = ($page - 1) * $limit;

            $orders = \Modules\Order\Order::getBuyerOrders(
                $buyerId,
                $status === "all" ? null : $status,
                $limit,
                $offset,
                $sort,
            );

            $ordersWithItems = [];
            $pdo = \Core\Database::getInstance();
            foreach ($orders as $order) {
                $orderItems = \Modules\Order\OrderItem::getOrderItemsWithDetails(
                    $order["order_id"],
                );
                foreach ($orderItems as &$item) {
                    $sqlCheck = "SELECT 1 FROM product_reviews
                                  WHERE order_id = ? AND product_id = ? LIMIT 1";
                    $stmtCheck = $pdo->prepare($sqlCheck);
                    $stmtCheck->execute([
                        $order["order_id"],
                        $item["product_id"],
                    ]);
                    $item["is_reviewed"] = (bool) $stmtCheck->fetch();
                }
                $order["items"] = $orderItems;
                $ordersWithItems[] = $order;
            }

            $pdo = \Core\Database::getInstance();
            $countSql =
                "SELECT COUNT(*) as total FROM orders WHERE buyer_id = :buyer_id";
            $countParams = ["buyer_id" => $buyerId];

            if ($status !== "all") {
                $countSql .= " AND status = :status";
                $countParams["status"] = $status;
            }

            $countStmt = $pdo->prepare($countSql);
            $countStmt->execute($countParams);
            $totalItems = $countStmt->fetch(\PDO::FETCH_ASSOC)["total"];
            $totalPages = ceil($totalItems / $limit);

            $statusCounts = $this->getOrderStatusCounts($buyerId);

            echo json_encode([
                "success" => true,
                "data" => [
                    "orders" => $ordersWithItems,
                    "pagination" => [
                        "current_page" => $page,
                        "total_pages" => $totalPages,
                        "total_items" => $totalItems,
                        "per_page" => $limit,
                    ],
                ],
                "counts" => $statusCounts,
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Failed to load orders: " . $e->getMessage(),
            ]);
        }
    }

    public function getOrderDetails()
    {
        header("Content-Type: application/json");

        if (ob_get_level()) {
            ob_clean();
        }

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required",
            ]);
            return;
        }

        try {
            $buyerId = $_SESSION["user"]["user_id"];
            $orderId = $_GET["order_id"] ?? null;
            if (!$orderId) {
                echo json_encode([
                    "success" => false,
                    "error" => "Order ID required",
                ]);
                return;
            }

            $order = \Modules\Order\Order::getOrderDetail($orderId, $buyerId);

            if (!$order) {
                echo json_encode([
                    "success" => false,
                    "error" => "Order not found",
                ]);
                return;
            }

            $orderItems = \Modules\Order\OrderItem::getOrderItemsWithDetails(
                $orderId,
            );

            if ($order) {
                foreach ($order as $key => $value) {
                    if (is_string($value)) {
                        $order[$key] = mb_convert_encoding(
                            $value,
                            "UTF-8",
                            "UTF-8",
                        );
                    }
                }
            }

            if ($orderItems) {
                foreach ($orderItems as &$item) {
                    foreach ($item as $key => $value) {
                        if (is_string($value)) {
                            $item[$key] = mb_convert_encoding(
                                $value,
                                "UTF-8",
                                "UTF-8",
                            );
                        }
                    }
                }
            }

            echo json_encode([
                "success" => true,
                "data" => [
                    "order" => $order,
                    "items" => $orderItems,
                ],
            ]);
        } catch (\Exception $e) {
            http_response_code(500);

            if (ob_get_level()) {
                ob_clean();
            }

            echo json_encode([
                "success" => false,
                "error" => "Failed to load order details: " . $e->getMessage(),
            ]);
        }
    }

    public function confirmReceived()
    {
        header("Content-Type: application/json");

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required",
            ]);
            return;
        }

        try {
            $buyerId = $_SESSION["user"]["user_id"];
            $buyerName = $_SESSION['user']['name'];
            $orderId = $_POST["order_id"] ?? null;

            if (!$orderId) {
                echo json_encode([
                    "success" => false,
                    "error" => "Order ID required",
                ]);
                return;
            }

            $store_id = \Modules\Order\Order::confirmOrderReceived(
                $orderId,
                $buyerId,
            );

            if ($store_id) {
                // Find seller ID from store ID to send notification
                $pdo = \Core\Database::getInstance();
                $stmt = $pdo->prepare("SELECT user_id FROM stores WHERE store_id = ?");
                $stmt->execute([$store_id]);
                $sellerId = $stmt->fetchColumn();

                if ($sellerId) {
                    NotificationService::send($sellerId, [
                        'title' => 'Pesanan Telah Diterima',
                        'body' => "Pembeli {$buyerName} telah mengkonfirmasi penerimaan pesanan #${orderId}.",
                        'url' => "/seller/orders/{$orderId}"
                    ]);
                }

                echo json_encode([
                    "success" => true,
                    "message" => "Order confirmed as received",
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "error" =>
                        "Failed to confirm order. Order may not be in delivery status.",
                ]);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Failed to confirm order: " . $e->getMessage(),
            ]);
        }
    }

    public function getRejectedOrders()
    {
        header("Content-Type: application/json");

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required",
            ]);
            return;
        }

        try {
            $buyerId = $_SESSION["user"]["user_id"];
            $rejectedOrders = \Modules\Order\Order::getRejectedOrders($buyerId);

            echo json_encode([
                "success" => true,
                "data" => $rejectedOrders,
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Failed to get rejected orders: " . $e->getMessage(),
            ]);
        }
    }

    public function getRefundAmount()
    {
        header("Content-Type: application/json");

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required",
            ]);
            return;
        }

        try {
            $orderId = $_GET["order_id"] ?? null;
            if (!$orderId) {
                echo json_encode([
                    "success" => false,
                    "error" => "Order ID required",
                ]);
                return;
            }

            $refundAmount = \Modules\Order\Order::calculateRefundAmount(
                $orderId,
            );

            echo json_encode([
                "success" => true,
                "amount" => $refundAmount,
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" =>
                    "Failed to calculate refund amount: " . $e->getMessage(),
            ]);
        }
    }

    public function downloadReceipt()
    {
        header("Content-Type: application/json");

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required",
            ]);
            return;
        }

        try {
            $orderId = $_GET["order_id"] ?? null;
            if (!$orderId) {
                echo json_encode([
                    "success" => false,
                    "error" => "Order ID required",
                ]);
                return;
            }

            echo json_encode([
                "success" => false,
                "error" => "PDF receipt download not implemented yet",
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Failed to download receipt: " . $e->getMessage(),
            ]);
        }
    }

    public function processCheckout()
    {
        header("Content-Type: application/json");

        if (ob_get_level()) {
            ob_clean();
        }

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required",
            ]);
            return;
        }

        // Feature flag check: CRITICAL - prevent checkout if disabled
        try {
            FeatureFlags::requireFeature(
                $_SESSION["user"]["user_id"],
                "checkout_enabled",
            );
        } catch (\Exception $e) {
            http_response_code(403);
            echo json_encode([
                "success" => false,
                "error" => $e->getMessage(),
                "feature_disabled" => true,
                "feature_name" => "checkout_enabled",
            ]);
            return;
        }

        try {
            $buyerId = $_SESSION["user"]["user_id"];
            $fullName = $_POST["full_name"] ?? "";
            $address = $_POST["shipping_address"] ?? "";
            $csrfToken = $_POST["csrf_token"] ?? "";
            $holdToken = $_POST["hold_token"] ?? "";

            if (empty($fullName) || empty($address)) {
                echo json_encode([
                    "success" => false,
                    "error" => "Nama dan alamat pengiriman harus diisi",
                ]);
                return;
            }

            if (strlen($fullName) < 3) {
                echo json_encode([
                    "success" => false,
                    "error" => "Nama minimal 3 karakter",
                ]);
                return;
            }

            if (strlen($address) < 10) {
                echo json_encode([
                    "success" => false,
                    "error" => "Alamat minimal 10 karakter",
                ]);
                return;
            }

            $checkoutService = new \Modules\Order\CheckoutService();
            $orderIds = $checkoutService->processCheckout($buyerId, $address);

            echo json_encode([
                "success" => true,
                "message" => "Checkout berhasil diproses",
                "order_ids" => $orderIds,
            ]);
        } catch (\Exception $e) {
            http_response_code(500);

            if (ob_get_level()) {
                ob_clean();
            }

            echo json_encode([
                "success" => false,
                "error" => "Gagal memproses checkout: " . $e->getMessage(),
            ]);
        }
    }

    public function getUserBalance()
    {
        header("Content-Type: application/json");

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required",
            ]);
            return;
        }

        try {
            $buyerId = $_SESSION["user"]["user_id"];
            $pdo = \Core\Database::getInstance();
            $stmt = $pdo->prepare(
                "SELECT balance FROM users WHERE user_id = :user_id",
            );
            $stmt->execute(["user_id" => $buyerId]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            echo json_encode([
                "success" => true,
                "balance" => (int) ($user["balance"] ?? 0),
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Failed to get user balance: " . $e->getMessage(),
            ]);
        }
    }

    public function validateCheckoutData()
    {
        header("Content-Type: application/json");

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required",
            ]);
            return;
        }

        // Feature flag check: checkout_enabled
        try {
            FeatureFlags::requireFeature(
                $_SESSION["user"]["user_id"],
                "checkout_enabled",
            );
        } catch (\Exception $e) {
            http_response_code(403);
            echo json_encode([
                "success" => false,
                "error" => $e->getMessage(),
                "feature_disabled" => true,
                "feature_name" => "checkout_enabled",
            ]);
            return;
        }

        try {
            $buyerId = $_SESSION["user"]["user_id"];
            $pdo = \Core\Database::getInstance();
            $stmt = $pdo->prepare(
                "SELECT balance FROM users WHERE user_id = :user_id",
            );
            $stmt->execute(["user_id" => $buyerId]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            echo json_encode([
                "success" => true,
                "balance" => (int) ($user["balance"] ?? 0),
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" =>
                    "Failed to validate checkout data: " . $e->getMessage(),
            ]);
        }
    }

    public function holdBalance()
    {
        header("Content-Type: application/json");

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            echo json_encode([
                "success" => false,
                "error" => "Authentication required",
            ]);
            return;
        }

        try {
            $buyerId = $_SESSION["user"]["user_id"];
            $amount = $_POST["amount"] ?? 0;

            if ($amount <= 0) {
                echo json_encode([
                    "success" => false,
                    "error" => "Invalid amount",
                ]);
                return;
            }

            $pdo = \Core\Database::getInstance();

            $stmt = $pdo->prepare(
                "SELECT balance FROM users WHERE user_id = :user_id",
            );
            $stmt->execute(["user_id" => $buyerId]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$user) {
                echo json_encode([
                    "success" => false,
                    "error" => "User not found",
                ]);
                return;
            }

            $currentBalance = (int) $user["balance"];

            if ($currentBalance < $amount) {
                echo json_encode([
                    "success" => false,
                    "error" => "Insufficient balance",
                    "required_amount" => $amount,
                    "available_amount" => $currentBalance,
                    "deficit" => $amount - $currentBalance,
                ]);
                return;
            }

            $holdToken = bin2hex(random_bytes(16));

            echo json_encode([
                "success" => true,
                "message" => "Balance validated successfully",
                "hold_token" => $holdToken,
                "balance_available" => $currentBalance,
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Failed to validate balance: " . $e->getMessage(),
            ]);
        }
    }

    private function getOrderStatusCounts(int $buyerId): array
    {
        $pdo = \Core\Database::getInstance();

        $statuses = [
            "all",
            "waiting_approval",
            "approved",
            "on_delivery",
            "received",
            "rejected",
        ];
        $counts = [];

        foreach ($statuses as $status) {
            if ($status === "all") {
                $stmt = $pdo->prepare(
                    "SELECT COUNT(*) as count FROM orders WHERE buyer_id = :buyer_id",
                );
                $stmt->execute(["buyer_id" => $buyerId]);
            } else {
                $stmt = $pdo->prepare(
                    "SELECT COUNT(*) as count FROM orders WHERE buyer_id = :buyer_id AND status = :status",
                );
                $stmt->execute(["buyer_id" => $buyerId, "status" => $status]);
            }

            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            $counts[$status] = (int) $result["count"];
        }

        return $counts;
    }

    private function sendJsonResponse(array $response)
    {
        header("Content-Type: application/json");
        echo json_encode($response);
    }
}
