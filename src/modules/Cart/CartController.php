<?php

namespace Modules\Cart;

use Modules\Cart\CartItem;
use Core\FeatureFlags;

class CartController
{
    private const VIEWS_PATH = __DIR__ . "/../../Views/";

    public function __construct()
    {
    }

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

    public function show()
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

        $buyerId = $_SESSION["user"]["user_id"];
        
        // Feature flag check: Allow viewing cart, but mark if checkout is disabled
        $checkoutEnabled = true;
        $checkoutDisabledReason = null;
        
        try {
            $checkoutEnabled = FeatureFlags::isEnabled('checkout_enabled');
            if (!$checkoutEnabled) {
                $checkoutDisabledReason = FeatureFlags::getDisabledReason('checkout_enabled') 
                    ?? 'Checkout is temporarily unavailable';
            }
        } catch (\Exception $e) {
            error_log("Feature flag check failed in cart view: " . $e->getMessage());
            // Fail open: allow viewing cart
        }
        
        $cartItems = CartItem::getByBuyerIdGroupedByStore($buyerId);
        $cartCount = CartItem::getCartCount($buyerId);

        $grandTotal = 0;
        foreach ($cartItems as $store) {
            $grandTotal += $store["subtotal"];
        }

        $this->render("buyer/cart.php", [
            "cartItems" => $cartItems,
            "cartCount" => $cartCount,
            "grandTotal" => $grandTotal,
            "isEmpty" => empty($cartItems),
            "checkoutEnabled" => $checkoutEnabled,
            "checkoutDisabledReason" => $checkoutDisabledReason,
        ]);
    }

    public function addItem()
    {
        header("Content-Type: application/json");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo json_encode([
                "success" => false,
                "message" => "Method not allowed",
            ]);
            return;
        }

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            http_response_code(401);
            echo json_encode([
                "success" => false,
                "message" => "Please login to add items to cart",
                "require_login" => true
            ]);
            return;
        }

        // Feature flag check: checkout_enabled
        try {
            FeatureFlags::requireFeature($_SESSION["user"]["user_id"], 'checkout_enabled');
        } catch (\Exception $e) {
            http_response_code(403);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage(),
                "feature_disabled" => true,
                "feature_name" => "checkout_enabled"
            ]);
            return;
        }

        $buyerId = $_SESSION["user"]["user_id"];
        $productId = $_POST["product_id"] ?? null;
        $quantity = (int) ($_POST["quantity"] ?? 1);

        if (!$productId || $quantity <= 0) {
            echo json_encode([
                "success" => false,
                "message" => "Invalid product or quantity",
            ]);
            return;
        }

        try {
            $cartItemId = CartItem::addItem($buyerId, $productId, $quantity);
            $cartCount = CartItem::getCartCount($buyerId);

            echo json_encode([
                "success" => true,
                "message" => "Item added to cart",
                "cart_count" => $cartCount,
                "cart_item_id" => $cartItemId,
            ]);
        } catch (\Exception $e) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage(),
            ]);
        }
    }

    public function updateQuantity()
    {
        header("Content-Type: application/json");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo json_encode([
                "success" => false,
                "message" => "Method not allowed",
            ]);
            return;
        }

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            http_response_code(401);
            echo json_encode([
                "success" => false,
                "message" => "Authentication required",
            ]);
            return;
        }

        // Feature flag check: checkout_enabled
        try {
            FeatureFlags::requireFeature($_SESSION["user"]["user_id"], 'checkout_enabled');
        } catch (\Exception $e) {
            http_response_code(403);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage(),
                "feature_disabled" => true,
                "feature_name" => "checkout_enabled"
            ]);
            return;
        }

        $buyerId = $_SESSION["user"]["user_id"];
        $cartItemId = $_POST["cart_item_id"] ?? null;
        $newQuantity = (int) ($_POST["quantity"] ?? 0);

        if (!$cartItemId || $newQuantity <= 0) {
            echo json_encode([
                "success" => false,
                "message" => "Invalid request",
            ]);
            return;
        }

        try {
            CartItem::updateQuantity($cartItemId, $newQuantity);
            $item = CartItem::getCartItemById($cartItemId, $buyerId);
            $cartItems = CartItem::getByBuyerIdGroupedByStore($buyerId);

            $grandTotal = 0;
            $storeSubtotal = 0;
            foreach ($cartItems as $store) {
                $grandTotal += $store["subtotal"];
                if ($store["store_id"] == $item["store_id"]) {
                    $storeSubtotal = $store["subtotal"];
                }
            }

            echo json_encode([
                "success" => true,
                "message" => "Quantity updated",
                "subtotal" => $item["price"] * $newQuantity,
                "store_subtotal" => $storeSubtotal,
                "grand_total" => $grandTotal,
            ]);
        } catch (\Exception $e) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage(),
            ]);
        }
    }

    public function removeItem()
    {
        header("Content-Type: application/json");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo json_encode([
                "success" => false,
                "message" => "Method not allowed",
            ]);
            return;
        }

                if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"]) ||
            !isset($_SESSION["user"]["role"]) ||
            strtoupper($_SESSION["user"]["role"]) !== "BUYER"
        ) {
            http_response_code(401);
            echo json_encode([
                "success" => false,
                "message" => "Authentication required",
            ]);
            return;
        }

        $buyerId = $_SESSION["user"]["user_id"];
        $cartItemId = $_POST["cart_item_id"] ?? null;

        if (!$cartItemId) {
            echo json_encode([
                "success" => false,
                "message" => "Invalid request",
            ]);
            return;
        }

        try {
            $item = CartItem::getCartItemById($cartItemId, $buyerId);
            if (!$item) {
                echo json_encode([
                    "success" => false,
                    "message" => "Item not found",
                ]);
                return;
            }

            CartItem::removeItem($cartItemId, $buyerId);
            $cartCount = CartItem::getCartCount($buyerId);
            $cartItems = CartItem::getByBuyerIdGroupedByStore($buyerId);

            $grandTotal = 0;
            foreach ($cartItems as $store) {
                $grandTotal += $store["subtotal"];
            }

            echo json_encode([
                "success" => true,
                "message" => "Item removed from cart",
                "cart_count" => $cartCount,
                "grand_total" => $grandTotal,
                "store_empty" => !in_array(
                    $item["store_id"],
                    array_column($cartItems, "store_id"),
                ),
            ]);
        } catch (\Exception $e) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage(),
            ]);
        }
    }

    public function getCartCount()
    {
        header("Content-Type: application/json");

        if (
            !isset($_SESSION["user"]) ||
            !isset($_SESSION["user"]["user_id"])
        ) {
            echo json_encode([
                "success" => false,
                "message" => "Not logged in",
            ]);
            return;
        }

        $cartCount = CartItem::getCartCount($_SESSION["user"]["user_id"]);
        echo json_encode([
            "success" => true,
            "cart_count" => $cartCount,
        ]);
    }
}
