<?php
namespace Modules\Cart;
//kena linting
use Core\Database;
use PDO;

class CartItem
{
    public ?int $cart_item_id;
    public int $buyer_id;
    public int $product_id;
    public int $quantity;
    public ?string $created_at;
    public ?string $updated_at;

    public function __construct(
        int $buyerId,
        int $productId,
        int $quantity,
        ?int $cartItemId = null,
        ?string $createdAt = null,
        ?string $updatedAt = null,
    ) {
        $this->buyer_id = $buyerId;
        $this->product_id = $productId;
        $this->quantity = $quantity;
        $this->cart_item_id = $cartItemId;
        $this->created_at = $createdAt;
        $this->updated_at = $updatedAt;
    }

    public function save(): bool
    {
        $pdo = Database::getInstance();

        if ($this->cart_item_id === null) {
            $stmt = $pdo->prepare(
                "INSERT INTO cart_items (buyer_id, product_id, quantity) VALUES (:buyer_id, :product_id, :quantity) ON CONFLICT (buyer_id, product_id) DO UPDATE SET quantity = cart_items.quantity + :quantity, updated_at = NOW()",
            );
            $result = $stmt->execute([
                "buyer_id" => $this->buyer_id,
                "product_id" => $this->product_id,
                "quantity" => $this->quantity,
            ]);

            if ($result) {
                $this->cart_item_id = (int) $pdo->lastInsertId();
            }
            return $result;
        } else {
            $stmt = $pdo->prepare(
                "UPDATE cart_items SET quantity = :quantity, updated_at = NOW() WHERE cart_item_id = :cart_item_id",
            );
            return $stmt->execute([
                "quantity" => $this->quantity,
                "cart_item_id" => $this->cart_item_id,
            ]);
        }
    }

    public static function findByBuyerId(int $buyerId): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT * FROM cart_items WHERE buyer_id = :buyer_id ORDER BY created_at DESC",
        );
        $stmt->execute(["buyer_id" => $buyerId]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $cartItems = [];
        foreach ($results as $row) {
            $cartItems[] = new CartItem(
                $row["buyer_id"],
                $row["product_id"],
                $row["quantity"],
                $row["cart_item_id"],
                $row["created_at"],
                $row["updated_at"],
            );
        }

        return $cartItems;
    }

    public static function getByBuyerIdGroupedByStore(int $buyerId): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT ci.*, p.product_name, p.price, p.main_image_path, p.stock,
                   s.store_id, s.store_name, u.name as seller_name
            FROM cart_items ci
            JOIN products p ON ci.product_id = p.product_id
            JOIN stores s ON p.store_id = s.store_id
            JOIN users u ON s.user_id = u.user_id
            WHERE ci.buyer_id = :buyer_id
            ORDER BY s.store_name, p.product_name
        ");
        $stmt->execute(["buyer_id" => $buyerId]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $grouped = [];
        foreach ($items as $item) {
            $storeId = $item["store_id"];
            if (!isset($grouped[$storeId])) {
                $grouped[$storeId] = [
                    "store_id" => $storeId,
                    "store_name" => $item["store_name"],
                    "seller_name" => $item["seller_name"],
                    "items" => [],
                    "subtotal" => 0,
                ];
            }

            $item["subtotal"] = $item["price"] * $item["quantity"];
            $grouped[$storeId]["items"][] = $item;
            $grouped[$storeId]["subtotal"] += $item["subtotal"];
        }

        return array_values($grouped);
    }

    public static function addItem(
        int $buyerId,
        int $productId,
        int $quantity = 1,
    ): int {
        $pdo = Database::getInstance();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                SELECT stock FROM products WHERE product_id = :product_id FOR UPDATE
            ");
            $stmt->execute(["product_id" => $productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                throw new \Exception("Product not found");
            }

            $stmt = $pdo->prepare("
                SELECT cart_item_id, quantity FROM cart_items
                WHERE buyer_id = :buyer_id AND product_id = :product_id FOR UPDATE
            ");
            $stmt->execute([
                "buyer_id" => $buyerId,
                "product_id" => $productId,
            ]);
            $existingItem = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($existingItem) {
                $newQuantity = $existingItem["quantity"] + $quantity;
                if ($newQuantity > $product["stock"]) {
                    throw new \Exception("Insufficient stock");
                }

                $stmt = $pdo->prepare("
                    UPDATE cart_items
                    SET quantity = :quantity, updated_at = CURRENT_TIMESTAMP
                    WHERE cart_item_id = :cart_item_id
                ");
                $stmt->execute([
                    "quantity" => $newQuantity,
                    "cart_item_id" => $existingItem["cart_item_id"],
                ]);
                $cartItemId = $existingItem["cart_item_id"];
            } else {
                if ($quantity > $product["stock"]) {
                    throw new \Exception("Insufficient stock");
                }

                $stmt = $pdo->prepare("
                    INSERT INTO cart_items (buyer_id, product_id, quantity, created_at, updated_at)
                    VALUES (:buyer_id, :product_id, :quantity, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
                    RETURNING cart_item_id
                ");
                $stmt->execute([
                    "buyer_id" => $buyerId,
                    "product_id" => $productId,
                    "quantity" => $quantity,
                ]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $cartItemId = $result["cart_item_id"];
            }

            $pdo->commit();
            return $cartItemId;
        } catch (\Exception $e) {
            $pdo->rollback();
            throw $e;
        }
    }

    public static function updateQuantity(
        int $cartItemId,
        int $newQuantity,
    ): bool {
        if ($newQuantity <= 0) {
            throw new \Exception("Quantity must be greater than 0");
        }

        $pdo = Database::getInstance();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                SELECT ci.product_id, ci.buyer_id, p.stock
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.product_id
                WHERE ci.cart_item_id = :cart_item_id FOR UPDATE
            ");
            $stmt->execute(["cart_item_id" => $cartItemId]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$item) {
                throw new \Exception("Cart item not found");
            }

            if ($newQuantity > $item["stock"]) {
                throw new \Exception("Insufficient stock");
            }

            $stmt = $pdo->prepare("
                UPDATE cart_items
                SET quantity = :quantity, updated_at = CURRENT_TIMESTAMP
                WHERE cart_item_id = :cart_item_id
            ");
            $stmt->execute([
                "quantity" => $newQuantity,
                "cart_item_id" => $cartItemId,
            ]);

            $pdo->commit();
            return true;
        } catch (\Exception $e) {
            $pdo->rollback();
            throw $e;
        }
    }

    public static function removeItem(int $cartItemId, int $buyerId): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("
            DELETE FROM cart_items
            WHERE cart_item_id = :cart_item_id AND buyer_id = :buyer_id
        ");
        return $stmt->execute([
            "cart_item_id" => $cartItemId,
            "buyer_id" => $buyerId,
        ]);
    }

    public static function clearCartForCheckout(
        int $buyerId,
        array $productIds,
    ): void {
        if (empty($productIds)) {
            return;
        }

        $pdo = Database::getInstance();
        $placeholders = str_repeat("?,", count($productIds) - 1) . "?";
        $stmt = $pdo->prepare("
            DELETE FROM cart_items
            WHERE buyer_id = ? AND product_id IN ($placeholders)
        ");
        $stmt->execute(array_merge([$buyerId], $productIds));
    }

    public static function getCartCount(int $buyerId): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count FROM cart_items WHERE buyer_id = :buyer_id
        ");
        $stmt->execute(["buyer_id" => $buyerId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result["count"];
    }

    public static function checkProductExists(
        int $buyerId,
        int $productId,
    ): ?array {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT cart_item_id, quantity FROM cart_items
            WHERE buyer_id = :buyer_id AND product_id = :product_id
        ");
        $stmt->execute(["buyer_id" => $buyerId, "product_id" => $productId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function getCartItemById(
        int $cartItemId,
        int $buyerId,
    ): ?array {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT ci.*, p.product_name, p.price, p.stock,
                   s.store_id, s.store_name
            FROM cart_items ci
            JOIN products p ON ci.product_id = p.product_id
            JOIN stores s ON p.store_id = s.store_id
            WHERE ci.cart_item_id = :cart_item_id AND ci.buyer_id = :buyer_id
        ");
        $stmt->execute([
            "cart_item_id" => $cartItemId,
            "buyer_id" => $buyerId,
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function delete(int $cartItemId): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "DELETE FROM cart_items WHERE cart_item_id = :cart_item_id",
        );
        return $stmt->execute(["cart_item_id" => $cartItemId]);
    }

    public static function findById(int $cartItemId): ?CartItem
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT * FROM cart_items WHERE cart_item_id = :cart_item_id",
        );
        $stmt->execute(["cart_item_id" => $cartItemId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new CartItem(
            $row["buyer_id"],
            $row["product_id"],
            $row["quantity"],
            $row["cart_item_id"],
            $row["created_at"],
            $row["updated_at"],
        );
    }
    public static function deleteByBuyerId(int $buyerId): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "DELETE FROM cart_items WHERE buyer_id = :buyer_id",
        );
        return $stmt->execute(["buyer_id" => $buyerId]);
    }
}
