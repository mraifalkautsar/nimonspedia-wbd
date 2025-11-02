<?php
namespace Modules\Seller;
use PDO;

class ProductModel {
    
    public function create( $store_id, $name, $description, $price, $stock, $image_path, array $category_ids) {
        $pdo = \Core\Database::getInstance();
        try {
            // $pdo->beginTransaction();
            $sql_product = "INSERT INTO products (store_id, product_name, description, price, stock, main_image_path) 
                            VALUES (?, ?, ?, ?, ?, ?) RETURNING product_id";
            
            $stmt_product = $pdo->prepare($sql_product);
            $stmt_product->execute([$store_id, $name, $description, $price, $stock, $image_path]);
            $product_id = $stmt_product->fetchColumn();

            if (!$product_id) {
                throw new \Exception("Gagal membuat produk.");
            }

            $sql_category = "INSERT INTO category_item (category_id, product_id) VALUES (?, ?)";
            $stmt_category = $pdo->prepare($sql_category);
            
            foreach ($category_ids as $cat_id) {
                $stmt_category->execute([(int)$cat_id, $product_id]);
            }

            // $pdo->commit();
            return $product_id;

        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e; 
        }
    }
    
    public function getAllByStore($store_id, $filters = []) {
        $pdo = \Core\Database::getInstance();
        try {
            $sql = "SELECT 
                        p.*, 
                        STRING_AGG(c.name, ', ') AS category_names,
                        STRING_AGG(CAST(c.category_id AS TEXT), ',') AS category_ids_list
                    FROM 
                        products p
                    LEFT JOIN 
                        category_item ci ON p.product_id = ci.product_id
                    LEFT JOIN
                        categories c ON ci.category_id = c.category_id
                    WHERE 
                        p.store_id = ? AND (p.deleted_at IS NULL)";
            
            $params = [$store_id];
            
            // Filter search 
            if (!empty($filters['search'])) {
                $sql .= " AND LOWER(p.product_name) LIKE LOWER(?)";
                $params[] = '%' . $filters['search'] . '%';
            }
            
            $sql .= " GROUP BY p.product_id";
            
            // Filter kategori
            if (!empty($filters['category_id'])) {
                $sql .= " HAVING STRING_AGG(CAST(c.category_id AS TEXT), ',') LIKE ?";
                $params[] = '%' . $filters['category_id'] . '%';
            }
            
            // Sort
            $allowed_sort = ['product_name', 'price', 'stock'];
            $sort_by = 'product_name';
            $sort_order = 'ASC';
            
            if (!empty($filters['sort_by']) && in_array($filters['sort_by'], $allowed_sort)) {
                $sort_by = $filters['sort_by'];
            }
            
            if (!empty($filters['sort_order']) && in_array(strtoupper($filters['sort_order']), ['ASC', 'DESC'])) {
                $sort_order = strtoupper($filters['sort_order']);
            }
            
            $sql .= " ORDER BY p.$sort_by $sort_order";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            throw $e;
        }
    }
    
    public function update($product_id, array $data, array $category_ids) {
        $pdo = \Core\Database::getInstance();
        $allowed = [
            'name' => 'product_name',
            'description' => 'description',
            'price' => 'price',
            'stock' => 'stock',
            'image_path' => 'main_image_path',
        ];

        $fields = [];
        $params = [];
        foreach ($allowed as $key => $col) {
            if (array_key_exists($key, $data)) {
                $fields[] = "$col = ?";
                $params[] = $data[$key];
            }
        }

        // if (empty($fields) && !array_key_exists('category_id', $data)) {
        //     throw new \InvalidArgumentException('No updatable fields provided.');
        // }

        try {
            // $pdo->beginTransaction();

            if (!empty($fields)) {
                $fields[] = "updated_at = CURRENT_TIMESTAMP";
                $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE product_id = ?";
                $params[] = $product_id;
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
            }
            $pdo->prepare("DELETE FROM category_item WHERE product_id = ?")->execute([$product_id]);

            $sql_category = "INSERT INTO category_item (category_id, product_id) VALUES (?, ?)";
            $stmt_category = $pdo->prepare($sql_category);
            
            foreach ($category_ids as $cat_id) {
                $stmt_category->execute([(int)$cat_id, $product_id]);
            }

            // $pdo->commit();
            return true;
        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function softDelete($product_id) {
        $pdo = \Core\Database::getInstance();
        try {
            $sql = "UPDATE products SET deleted_at = CURRENT_TIMESTAMP WHERE product_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$product_id]);
            return $stmt->rowCount() > 0;
        } catch (\Exception $e) {
            throw $e;
        }
    }
}

?>