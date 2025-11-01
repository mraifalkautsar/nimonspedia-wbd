<?php
namespace Modules\Order;

use Core\Database;

class OrderItem
{
    public ?int $order_item_id;
    public int $order_id;
    public int $product_id;
    public int $quantity;
    public int $price_at_order;
    public int $subtotal;

    public function __construct(array $data)
    {
        $this->order_item_id = $data["order_item_id"] ?? null;
        $this->order_id = $data["order_id"];
        $this->product_id = $data["product_id"];
        $this->quantity = $data["quantity"];
        $this->price_at_order = $data["price_at_order"];
        $this->subtotal = $data["subtotal"];
    }

    public function save(): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "INSERT INTO order_items (order_id, product_id, quantity, price_at_order, subtotal)
             VALUES (:order_id, :product_id, :quantity, :price_at_order, :subtotal)",
        );
        return $stmt->execute([
            "order_id" => $this->order_id,
            "product_id" => $this->product_id,
            "quantity" => $this->quantity,
            "price_at_order" => $this->price_at_order,
            "subtotal" => $this->subtotal,
        ]);
    }

    public static function getOrderItemsWithDetails(int $orderId): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT oi.*, p.product_name, p.main_image_path, p.description,
                    s.store_name, u_seller.name as seller_name, u_seller.email as seller_email
             FROM order_items oi
             JOIN products p ON oi.product_id = p.product_id
             JOIN stores s ON p.store_id = s.store_id
             JOIN users u_seller ON s.user_id = u_seller.user_id
             WHERE oi.order_id = :order_id
             ORDER BY oi.order_item_id ASC",
        );
        $stmt->execute(["order_id" => $orderId]);

        $items = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $items[] = $row;
        }

        return $items;
    }

    public static function getProductThumbnail(int $productId): ?string
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT main_image_path FROM products WHERE product_id = :product_id",
        );
        $stmt->execute(["product_id" => $productId]);

        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result ? $result["main_image_path"] : null;
    }

    public static function calculateOrderSubtotal(int $orderId): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(subtotal), 0) as subtotal FROM order_items WHERE order_id = :order_id",
        );
        $stmt->execute(["order_id" => $orderId]);

        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return (int) $result["subtotal"];
    }

    public static function getOrderItemsCount(int $orderId): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(quantity), 0) as total_items FROM order_items WHERE order_id = :order_id",
        );
        $stmt->execute(["order_id" => $orderId]);

        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return (int) $result["total_items"];
    }

    public static function getOrderProductsCount(int $orderId): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) as distinct_products FROM order_items WHERE order_id = :order_id",
        );
        $stmt->execute(["order_id" => $orderId]);

        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return (int) $result["distinct_products"];
    }

    public static function getItemsForReceipt(int $orderId): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT p.product_name, oi.quantity, oi.price_at_order, oi.subtotal,
                    p.main_image_path
             FROM order_items oi
             JOIN products p ON oi.product_id = p.product_id
             WHERE oi.order_id = :order_id
             ORDER BY oi.order_item_id ASC",
        );
        $stmt->execute(["order_id" => $orderId]);

        $items = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $items[] = $row;
        }

        return $items;
    }
}
