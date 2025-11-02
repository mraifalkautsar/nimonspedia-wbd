<?php
namespace Modules\Seller;
use PDO;

class DashboardModel {

    /**
     * Ambil statistik toko
     */
    public function getStoreStats(int $store_id) {
        $pdo = \Core\Database::getInstance();
        try {
            $stats = [];

            // Total produk unik (bukan quantity)
            $sql_products = "SELECT COUNT(*) FROM products WHERE store_id = ? AND deleted_at IS NULL";
            $stmt = $pdo->prepare($sql_products);
            $stmt->execute([$store_id]);
            $stats['total_products'] = (int) $stmt->fetchColumn();

            // Pending orders (waiting_approval)
            $sql_pending = "SELECT COUNT(*) FROM orders WHERE store_id = ? AND status = 'waiting_approval'";
            $stmt = $pdo->prepare($sql_pending);
            $stmt->execute([$store_id]);
            $stats['pending_orders'] = (int) $stmt->fetchColumn();

            // Produk stok menipis (< 10)
            $sql_low_stock = "SELECT COUNT(*) FROM products WHERE store_id = ? AND stock < 10 AND deleted_at IS NULL";
            $stmt = $pdo->prepare($sql_low_stock);
            $stmt->execute([$store_id]);
            $stats['low_stock_products'] = (int) $stmt->fetchColumn();

            // Total pendapatan (dari order yang sudah received)
            $sql_revenue = "SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE store_id = ? AND status = 'received'";
            $stmt = $pdo->prepare($sql_revenue);
            $stmt->execute([$store_id]);
            $stats['total_revenue'] = (int) $stmt->fetchColumn();

            return $stats;

        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Ambil informasi toko
     */
    public function getStoreInfo(int $store_id) {
        $pdo = \Core\Database::getInstance();
        try {
            $sql = "SELECT store_id, store_name, store_description, store_logo_path, balance 
                    FROM stores WHERE store_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$store_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Update informasi toko
     */
    public function updateStoreInfo(int $store_id, array $data) {
        $pdo = \Core\Database::getInstance();
        $allowed = [
            'store_name' => 'store_name',
            'store_description' => 'store_description',
            'store_logo_path' => 'store_logo_path',
        ];

        $fields = [];
        $params = [];

        foreach ($allowed as $key => $col) {
            if (array_key_exists($key, $data)) {
                $fields[] = "$col = ?";
                $params[] = $data[$key];
            }
        }

        if (empty($fields)) {
            return false;
        }

        try {
            $fields[] = "updated_at = CURRENT_TIMESTAMP";
            $sql = "UPDATE stores SET " . implode(', ', $fields) . " WHERE store_id = ?";
            $params[] = $store_id;

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount() > 0;

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getPerformanceData(int $store_id) {
        $pdo = \Core\Database::getInstance();
        try {
            $sql = "
                SELECT
                    p.product_id,
                    p.product_name,
                    p.price,
                    p.stock,
                    COALESCE(SUM(oi.quantity), 0) AS total_units_sold,
                    COALESCE(SUM(oi.subtotal), 0) AS total_revenue_per_product
                FROM
                    products p
                LEFT JOIN
                    order_items oi ON p.product_id = oi.product_id
                LEFT JOIN
                    orders o ON oi.order_id = o.order_id AND o.status = 'received'
                WHERE
                    p.store_id = ? AND p.deleted_at IS NULL
                GROUP BY
                    p.product_id, p.product_name, p.price, p.stock
                ORDER BY
                    total_revenue_per_product DESC;
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$store_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            throw $e;
        }
    }
}
?>