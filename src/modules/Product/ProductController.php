<?php
namespace Modules\Product;

use Core\Database;
use Modules\Category\Category;
use Modules\Product\Product;
use Modules\Store\Store;

class ProductController
{
    private const VIEWS_PATH = __DIR__ . "/../../Views/";

    public function index(): void
    {
        $categories = Category::getAll();

        $page = isset($_GET["page"]) ? (int) $_GET["page"] : 1;
        $limit = 10;
        $keyword = $_GET["keyword"] ?? null;
        $categoryIds =
            isset($_GET["categories"]) && is_array($_GET["categories"])
                ? $_GET["categories"]
                : [];
        $minPrice =
            isset($_GET["min_price"]) && $_GET["min_price"] !== ""
                ? (int) $_GET["min_price"]
                : null;
        $maxPrice =
            isset($_GET["max_price"]) && $_GET["max_price"] !== ""
                ? (int) $_GET["max_price"]
                : null;
        $advancedSearch = isset($_GET["advanced_search"]);

        $productsData = Product::search(
            $keyword,
            $categoryIds,
            $minPrice,
            $maxPrice,
            $page,
            $limit,
            $advancedSearch,
        );

        $this->render("buyer/home.php", [
            "products" => $productsData["data"],
            "totalProducts" => $productsData["total"],
            "currentPage" => $productsData["page"],
            "limit" => $productsData["limit"],
            "categories" => $categories,
            "keyword" => $keyword,
            "selectedCategories" => $categoryIds,
            "minPrice" => $minPrice,
            "maxPrice" => $maxPrice,
            "advancedSearch" => $advancedSearch,
        ]);
    }

    public function showProducts(): void
    {
        $this->render("seller/products.php", []);
    }

    public function search(): void
    {
        header("Content-Type: application/json");

        $keyword = $_GET["keyword"] ?? null;
        $categoryIds = [];

        // Handle both array and single category formats
        if (isset($_GET["categories"]) && is_array($_GET["categories"])) {
            $categoryIds = array_map("intval", $_GET["categories"]);
        } elseif (isset($_GET["category_id"])) {
            $categoryIds = [(int) $_GET["category_id"]];
        }

        $minPrice =
            isset($_GET["min_price"]) && $_GET["min_price"] !== ""
                ? (int) $_GET["min_price"]
                : null;
        $maxPrice =
            isset($_GET["max_price"]) && $_GET["max_price"] !== ""
                ? (int) $_GET["max_price"]
                : null;
        $page = isset($_GET["page"]) ? (int) $_GET["page"] : 1;
        $limit = isset($_GET["limit"]) ? (int) $_GET["limit"] : 10;
        $advancedSearch = isset($_GET["advanced_search"]);

        $allowedLimits = [5, 10, 20, 30];
        if (!in_array($limit, $allowedLimits)) {
            $limit = 10;
        }

        $productsData = Product::search(
            $keyword,
            $categoryIds,
            $minPrice,
            $maxPrice,
            $page,
            $limit,
            $advancedSearch,
        );

        echo json_encode($productsData);
    }

    public function show(int $productId): void
    {
        $product = Product::findById($productId);

        if (!$product) {
            header("Location: /");
            exit();
        }

        $store = Store::findById($product->store_id);

        if (!$store) {
            header("Location: /");
            exit();
        }

        // Check checkout feature flag
        $userId = $_SESSION["user"]["user_id"] ?? 0;
        $flagResult = \Core\FeatureFlags::checkFeature(
            $userId,
            "checkout_enabled",
        );
        $checkoutEnabled = $flagResult["enabled"];
        $checkoutDisabledReason = $flagResult["reason"];

        // Check chat feature flag
        $chatFlagResult = \Core\FeatureFlags::checkFeature(
            $userId,
            "chat_enabled",
        );
        $chatEnabled = $chatFlagResult["enabled"];
        $chatDisabledReason = $chatFlagResult["reason"];

        $db = Database::getInstance();

        $sqlReviews = "
            SELECT
                r.*,
                u.name as user_name,
                rep.reply_text,
                rep.created_at as reply_date,
                replier.name as replier_name,
                replier.role as replier_role
            FROM product_reviews r
            JOIN users u ON r.user_id = u.user_id
            -- Left Join ke tabel reply untuk cek apakah sudah ada balasan
            LEFT JOIN review_replies rep ON r.review_id = rep.review_id
            LEFT JOIN users replier ON rep.user_id = replier.user_id
            WHERE r.product_id = :pid
            ORDER BY r.created_at DESC
            LIMIT 10
        ";
        // $stmtReviews = $db->prepare($sqlReviews);
        // $stmtReviews->execute(['pid' => $productId]);
        // $reviews = $stmtReviews->fetchAll();

        $currentUserRole = $_SESSION["user"]["role"] ?? "";

        if (strtoupper($currentUserRole) !== "ADMIN") {
            $sqlReviews = str_replace(
                "WHERE r.product_id = :pid",
                "WHERE r.product_id = :pid AND r.is_hidden = FALSE",
                $sqlReviews,
            );
        }

        $stmtReviews = $db->prepare($sqlReviews);
        $stmtReviews->execute(["pid" => $productId]);
        $reviews = $stmtReviews->fetchAll();

        $canReview = false;
        $validOrderId = null;

        if (isset($_SESSION["user"])) {
            $currentUserId =
                $_SESSION["user"]["user_id"] ?? $_SESSION["user"]["id"];

            $sqlCheck = "
                SELECT o.order_id
                FROM orders o
                JOIN order_items oi ON o.order_id = oi.order_id
                LEFT JOIN product_reviews r ON o.order_id = r.order_id AND r.product_id = :pid
                WHERE o.user_id = :uid
                  AND oi.product_id = :pid2
                  AND o.status = 'received'
                  AND r.review_id IS NULL
                LIMIT 1
            ";

            try {
                $stmtCheck = $db->prepare($sqlCheck);
                $stmtCheck->execute([
                    "uid" => $currentUserId,
                    "pid" => $productId,
                    "pid2" => $productId,
                ]);
                $validOrder = $stmtCheck->fetch();

                if ($validOrder) {
                    $canReview = true;
                    $validOrderId = $validOrder["order_id"];
                }
            } catch (\Exception $e) {
                error_log("Review check error: " . $e->getMessage());
            }
        }

        $this->render("buyer/product-detail.php", [
            "product" => $product,
            "store" => $store,
            "checkoutEnabled" => $checkoutEnabled,
            "checkoutDisabledReason" => $checkoutDisabledReason,
            "chatEnabled" => $chatEnabled,
            "chatDisabledReason" => $chatDisabledReason,
            "reviews" => $reviews,
            "canReview" => $canReview,
            "validOrderId" => $validOrderId,
        ]);
    }

    private function render(string $viewFile, array $vars = []): void
    {
        $viewPath = self::VIEWS_PATH . ltrim($viewFile, "/");
        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo "View not found: " . htmlspecialchars($viewPath);
            exit();
        }
        extract($vars, EXTR_SKIP);
        require $viewPath;
    }
}
