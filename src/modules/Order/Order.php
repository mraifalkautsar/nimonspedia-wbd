<?php
namespace Modules\Order;

use Core\Database;
use PDO;

class Order
{
    public ?int $order_id;
    public int $buyer_id;
    public int $store_id;
    public int $total_price;
    public string $shipping_address;
    public string $status;
    public ?string $reject_reason;
    public ?string $confirmed_at;
    public ?string $delivery_time;
    public ?string $received_at;
    public ?string $created_at;

    public function __construct(array $data)
    {
        $this->order_id = $data["order_id"] ?? null;
        $this->buyer_id = $data["buyer_id"];
        $this->store_id = $data["store_id"];
        $this->total_price = $data["total_price"];
        $this->shipping_address = $data["shipping_address"];
        $this->status = $data["status"] ?? "waiting_approval";
        $this->reject_reason = $data["reject_reason"] ?? null;
        $this->confirmed_at = $data["confirmed_at"] ?? null;
        $this->delivery_time = $data["delivery_time"] ?? null;
        $this->received_at = $data["received_at"] ?? null;
        $this->created_at = $data["created_at"] ?? null;
    }

    public function save(): bool
    {
        $pdo = Database::getInstance();
        if ($this->order_id === null) {
            $stmt = $pdo->prepare(
                "INSERT INTO orders (buyer_id, store_id, total_price, shipping_address, status)
                 VALUES (:buyer_id, :store_id, :total_price, :shipping_address, :status)",
            );
            $result = $stmt->execute([
                "buyer_id" => $this->buyer_id,
                "store_id" => $this->store_id,
                "total_price" => $this->total_price,
                "shipping_address" => $this->shipping_address,
                "status" => $this->status,
            ]);

            if ($result) {
                $this->order_id = (int) $pdo->lastInsertId();
            }
            return $result;
        } else {
            $stmt = $pdo->prepare(
                "UPDATE orders SET
                    status = :status,
                    reject_reason = :reject_reason,
                    confirmed_at = :confirmed_at,
                    delivery_time = :delivery_time,
                    received_at = :received_at,
                    updated_at = NOW()
                 WHERE order_id = :order_id",
            );
            return $stmt->execute([
                "status" => $this->status,
                "reject_reason" => $this->reject_reason,
                "confirmed_at" => $this->confirmed_at,
                "delivery_time" => $this->delivery_time,
                "received_at" => $this->received_at,
                "order_id" => $this->order_id,
            ]);
        }
    }

    public static function findById(int $orderId): ?Order
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT * FROM orders WHERE order_id = :order_id",
        );
        $stmt->execute(["order_id" => $orderId]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ? new self($data) : null;
    }
}
