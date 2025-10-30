<?php
namespace Modules\Seller;
use PDO;

class ProductModel {
    
    public function create( $store_id, $name, $description, $price, $stock, $image_path, $category_id) {
        $pdo = \Core\Database::getInstance();
        try {
            $pdo->beginTransaction();
            $sql_product = "INSERT INTO products (store_id, product_name, description, price, stock, main_image_path) 
                            VALUES (?, ?, ?, ?, ?, ?) RETURNING product_id";
            
            $stmt_product = $pdo->prepare($sql_product);
            $stmt_product->execute([$store_id, $name, $description, $price, $stock, $image_path]);
            
            // Ambil product_id yang baru saja dibuat
            $product_id = $stmt_product->fetchColumn();

            // 2. Simpan ke tabel 'category_item' 
            $sql_category = "INSERT INTO category_item (category_id, product_id) VALUES (?, ?)";
            $stmt_category = $pdo->prepare($sql_category);
            $stmt_category->execute([$category_id, $product_id]);

            // Jika semua berhasil, simpan perubahan
            $pdo->commit();
            
            return $product_id; // Kembalikan ID produk baru

        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e; 
        }
    }
    
    public function getAllByStore($store_id) {
        $pdo = \Core\Database::getInstance();
        try {
            $sql = "SELECT p.*, ci.category_id
                    FROM products p
                    LEFT JOIN category_item ci ON p.product_id = ci.product_id
                    WHERE p.store_id = ? AND (p.deleted_at IS NULL)
                    ORDER BY p.product_name ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$store_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            throw $e;
        }
    }
    
    public function update($product_id, array $data) {
        $pdo = \Core\Database::getInstance();
        $allowed = [
            'name' => 'product_name',
            'description' => 'description',
            'price' => 'price',
            'stock' => 'stock',
            'image_path' => 'main_image_path',
        ];

        // pastikan ada data untuk diupdate
        $fields = [];
        $params = [];
        foreach ($allowed as $key => $col) {
            if (array_key_exists($key, $data)) {
                $fields[] = "$col = ?";
                $params[] = $data[$key];
            }
        }

        if (empty($fields) && !array_key_exists('category_id', $data)) {
            throw new \InvalidArgumentException('No updatable fields provided.');
        }

        try {
            $pdo->beginTransaction();

            if (!empty($fields)) {
                // tambahkan updated_at
                $fields[] = "updated_at = CURRENT_TIMESTAMP";
                $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE product_id = ?";
                $params[] = $product_id;
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
            }

            // jika ada perubahan kategori, lakukan insert/update ke category_item
            if (array_key_exists('category_id', $data)) {
                $category_id = $data['category_id'];
                // cek apakah sudah ada relasi
                $chk = $pdo->prepare("SELECT COUNT(*) FROM category_item WHERE product_id = ?");
                $chk->execute([$product_id]);
                $exists = (int)$chk->fetchColumn() > 0;

                if ($exists) {
                    $upd = $pdo->prepare("UPDATE category_item SET category_id = ? WHERE product_id = ?");
                    $upd->execute([$category_id, $product_id]);
                } else {
                    $ins = $pdo->prepare("INSERT INTO category_item (category_id, product_id) VALUES (?, ?)");
                    $ins->execute([$category_id, $product_id]);
                }
            }

            $pdo->commit();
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