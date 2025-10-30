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

    public function __construct(
        int $buyerId,
        int $productId,
        int $quantity,
        ?int $cartItemId = null,
    ) {
        $this->buyer_id = $buyerId;
        $this->product_id = $productId;
        $this->quantity = $quantity;
        $this->cart_item_id = $cartItemId;
    }

    public function save(): bool
    {
        $pdo = Database::getInstance();

        if ($this->cart_item_id === null) {
            // INSERT new item
            $stmt = $pdo->prepare(
                "INSERT INTO cart_items (buyer_id, product_id, quantity) VALUES (:buyer_id, :product_id, :quantity)",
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
            // UPDATE existing item
            $stmt = $pdo->prepare(
                "UPDATE cart_items SET buyer_id = :buyer_id, product_id = :product_id, quantity = :quantity WHERE cart_item_id = :cart_item_id",
            );
            return $stmt->execute([
                "buyer_id" => $this->buyer_id,
                "product_id" => $this->product_id,
                "quantity" => $this->quantity,
                "cart_item_id" => $this->cart_item_id,
            ]);
        }
    }

    public static function findByUserId(int $userId): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT * FROM cart_items WHERE buyer_id = :buyer_id",
        );
        $stmt->execute(["buyer_id" => $userId]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $cartItems = [];
        foreach ($results as $row) {
            $cartItems[] = new CartItem(
                $row["buyer_id"],
                $row["product_id"],
                $row["quantity"],
                $row["cart_item_id"],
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
        );
    }
}
