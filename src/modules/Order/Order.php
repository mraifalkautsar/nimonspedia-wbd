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

    public static function getBuyerOrders(
        int $buyerId,
        ?string $status = null,
        ?int $limit = null,
        ?int $offset = null,
        string $sort = "date_desc",
        ?string $dateFrom = null,
        ?string $dateTo = null,
    ): array {
        $pdo = Database::getInstance();

        $sql = "SELECT o.*, s.store_name, u_seller.name as seller_name, u_seller.email as seller_email
                FROM orders o
                JOIN stores s ON o.store_id = s.store_id
                JOIN users u_seller ON s.user_id = u_seller.user_id
                WHERE o.buyer_id = :buyer_id";

        $params = ["buyer_id" => $buyerId];

        if ($status && $status !== "all") {
            $sql .= " AND o.status = :status";
            $params["status"] = $status;
        }

        if ($dateFrom) {
            $sql .= " AND DATE(o.created_at) >= :date_from";
            $params["date_from"] = $dateFrom;
        }

        if ($dateTo) {
            $sql .= " AND DATE(o.created_at) <= :date_to";
            $params["date_to"] = $dateTo;
        }

        switch ($sort) {
            case "date_asc":
                $sql .= " ORDER BY o.created_at ASC";
                break;
            case "date_desc":
            default:
                $sql .= " ORDER BY o.created_at DESC";
                break;
        }

        if ($limit) {
            $sql .= " LIMIT :limit";
            $params["limit"] = $limit;
        }

        if ($offset) {
            $sql .= " OFFSET :offset";
            $params["offset"] = $offset;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $orders = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $orders[] = $row;
        }

        return $orders;
    }

    public static function getOrderDetail(int $orderId, int $buyerId): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT o.*, s.store_name, s.store_logo_path,
                    u_seller.name as seller_name, u_seller.email as seller_email,
                    u_buyer.name as buyer_name, u_buyer.email as buyer_email
                FROM orders o
                JOIN stores s ON o.store_id = s.store_id
                JOIN users u_seller ON s.user_id = u_seller.user_id
                JOIN users u_buyer ON o.buyer_id = u_buyer.user_id
                WHERE o.order_id = :order_id AND o.buyer_id = :buyer_id",
        );
        $stmt->execute(["order_id" => $orderId, "buyer_id" => $buyerId]);

        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        return $order ?: null;
    }

    public static function updateOrderStatus(
        int $orderId,
        string $status,
        ?string $reason = null,
    ): bool {
        $pdo = Database::getInstance();

        $sql = "UPDATE orders SET status = :status";
        $params = ["status" => $status, "order_id" => $orderId];

        if ($reason) {
            $sql .= ", reject_reason = :reject_reason";
            $params["reject_reason"] = $reason;
        }

        if ($status === "approved") {
            $sql .= ", confirmed_at = NOW()";
        } elseif ($status === "received") {
            $sql .= ", received_at = NOW()";
        }

        $sql .= " WHERE order_id = :order_id";

        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public static function confirmOrderReceived(
        int $orderId,
        int $buyerId,
    ): ?int {
        $order = self::findById($orderId);
        if (!$order || $order->buyer_id !== $buyerId) {
            return null;
        }

        if ($order->status !== "on_delivery") {
            return null;
        }

        $success = self::updateOrderStatus($orderId, "received");

        if ($success) {
            // On success, return the store_id for notification purposes
            return $order->store_id;
        }

        return null;
    }

    public static function checkAutoConfirmEligibility(int $orderId): bool
    {
        $order = self::findById($orderId);
        if (!$order) {
            return false;
        }

        return $order->status === "on_delivery" &&
            $order->delivery_time &&
            strtotime($order->delivery_time) <= time();
    }

    public static function getRejectedOrders(int $buyerId): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT o.*, s.store_name, s.store_logo_path,
                    u_seller.name as seller_name, u_seller.email as seller_email
                FROM orders o
                JOIN stores s ON o.store_id = s.store_id
                JOIN users u_seller ON s.user_id = u_seller.user_id
                WHERE o.buyer_id = :buyer_id AND o.status = 'rejected'
                ORDER BY o.created_at DESC",
        );
        $stmt->execute(["buyer_id" => $buyerId]);

        $orders = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $orders[] = $row;
        }

        return $orders;
    }

    public static function calculateRefundAmount(int $orderId): int
    {
        $order = self::findById($orderId);
        if (!$order || $order->status !== "rejected") {
            return 0;
        }

        return $order->total_price;
    }

    public static function processRefund(int $orderId): bool
    {
        $pdo = Database::getInstance();
        $pdo->beginTransaction();

        $order = self::findById($orderId);
        if (!$order || $order->status !== "rejected") {
            $pdo->rollBack();
            return false;
        }

        $stmt = $pdo->prepare(
            "UPDATE users SET balance = balance + :refund_amount WHERE user_id = :buyer_id",
        );
        $refundResult = $stmt->execute([
            "refund_amount" => $order->total_price,
            "buyer_id" => $order->buyer_id,
        ]);

        if (!$refundResult) {
            $pdo->rollBack();
            return false;
        }

        $pdo->commit();
        return true;
    }
}
