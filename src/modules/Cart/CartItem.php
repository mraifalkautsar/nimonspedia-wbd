<?php
namespace Modules\Cart;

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
