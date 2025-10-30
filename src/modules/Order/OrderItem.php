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
}
