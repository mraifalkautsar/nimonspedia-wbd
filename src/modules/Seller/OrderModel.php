<?php
namespace Modules\Seller;
use PDO;

class OrderModel {

    public function getOrdersByStore( int $store_id, ?string $status, ?string $search, int $limit, int $offset) {
        $pdo = \Core\Database::getInstance();
        $params = [$store_id];
        $sql = "SELECT o.order_id, o.created_at, u.name as buyer_name, o.total_price, o.status
                FROM orders o
                JOIN users u ON o.buyer_id = u.user_id
                WHERE o.store_id = ?";

        if (!empty($status)) {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            if (is_numeric($search)) {
                $sql .= " AND o.order_id = ?";
                $params[] = (int)$search;
            } else {

                $sql .= " AND u.name LIKE ?"; 
                $params[] = '%' . $search . '%';
            }
        }

        $sql .= " ORDER BY o.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            throw $e;
        }
    }
    
    public function countOrdersByStore(int $store_id, ?string $status, ?string $search) {
        $pdo = \Core\Database::getInstance();
        $params = [$store_id];
        $sql = "SELECT COUNT(o.order_id)
                FROM orders o
                JOIN users u ON o.buyer_id = u.user_id
                WHERE o.store_id = ?";

        if (!empty($status)) {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }

        if (!empty($search)) {
            if (is_numeric($search)) {
                $sql .= " AND o.order_id = ?";
                $params[] = (int)$search;
            } else {
                $sql .= " AND u.name ILIKE ?";
                $params[] = '%' . $search . '%';
            }
        }

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return (int)$stmt->fetchColumn();
        } catch (\Exception $e) {
            throw $e;
        }
    }

    
    public function getOrderDetails(int $order_id, int $store_id) {
        $details = [];
        $pdo = \Core\Database::getInstance();
        $order_sql = "SELECT o.*, u.name as buyer_name, u.email as buyer_email
                      FROM orders o
                      JOIN users u ON o.buyer_id = u.user_id
                      WHERE o.order_id = ? AND o.store_id = ?";
        $stmt_order = $pdo->prepare($order_sql);
        $stmt_order->execute([$order_id, $store_id]);
        $details['order'] = $stmt_order->fetch(PDO::FETCH_ASSOC);

        if (!$details['order']) {
            return null; // Pesanan tidak ditemukan atau bukan milik seller
        }

        $items_sql = "SELECT oi.*, p.product_name, p.main_image_path
                      FROM order_items oi
                      JOIN products p ON oi.product_id = p.product_id
                      WHERE oi.order_id = ?";
        $stmt_items = $pdo->prepare($items_sql);
        $stmt_items->execute([$order_id]);
        $details['items'] = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

        return $details;
    }

    public function approveOrder(int $order_id, int $store_id): ?int {
        $pdo = \Core\Database::getInstance();
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("SELECT buyer_id FROM orders WHERE order_id = ? AND store_id = ? AND status = 'waiting_approval' FOR UPDATE");
            $stmt->execute([$order_id, $store_id]);
            $buyer_id = $stmt->fetchColumn();

            if (!$buyer_id) {
                $pdo->rollBack();
                return null; // Order not found or not in correct state
            }

            $sql = "UPDATE orders 
                    SET status = 'approved', confirmed_at = CURRENT_TIMESTAMP 
                    WHERE order_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$order_id]);

            $pdo->commit();
            
            return (int)$buyer_id;
        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
    public function setOrderDelivery(int $order_id, int $store_id, string $delivery_time): ?int {
        $pdo = \Core\Database::getInstance();
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("SELECT buyer_id FROM orders WHERE order_id = ? AND store_id = ? AND status = 'approved' FOR UPDATE");
            $stmt->execute([$order_id, $store_id]);
            $buyer_id = $stmt->fetchColumn();

            if (!$buyer_id) {
                $pdo->rollBack();
                return null;
            }

            $sql = "UPDATE orders 
                    SET status = 'on_delivery', delivery_time = ? 
                    WHERE order_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$delivery_time, $order_id]);
            
            $pdo->commit();

            return (int)$buyer_id;
        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function rejectOrder(int $order_id, int $store_id, string $reason): ?int {
        $pdo = \Core\Database::getInstance();
        $order_sql = "SELECT buyer_id, total_price, status FROM orders WHERE order_id = ? AND store_id = ?";
        $order_stmt = $pdo->prepare($order_sql);
        $order_stmt->execute([$order_id, $store_id]);
        $order = $order_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order || $order['status'] !== 'waiting_approval') {
            throw new \Exception("Pesanan tidak valid atau sudah diproses.");
        }

        $buyer_id = $order['buyer_id'];
        $total_price = $order['total_price'];

        try {
            $pdo->beginTransaction();

            $update_order_sql = "UPDATE orders 
                                 SET status = 'rejected', reject_reason = ?, confirmed_at = CURRENT_TIMESTAMP 
                                 WHERE order_id = ?";
            $pdo->prepare($update_order_sql)->execute([$reason, $order_id]);

            $update_buyer_sql = "UPDATE users SET balance = balance + ? WHERE user_id = ?";
            $pdo->prepare($update_buyer_sql)->execute([$total_price, $buyer_id]);

            $items_sql = "SELECT product_id, quantity FROM order_items WHERE order_id = ?";
            $items_stmt = $pdo->prepare($items_sql);
            $items_stmt->execute([$order_id]);
            $items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);

            $restore_stock_sql = "UPDATE products SET stock = stock + ? WHERE product_id = ?";
            $restore_stmt = $pdo->prepare($restore_stock_sql);
            
            foreach ($items as $item) {
                if ($item['product_id']) {
                    $restore_stmt->execute([$item['quantity'], $item['product_id']]);
                }
            }

            $pdo->commit();
            return (int)$buyer_id;

        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
?>