<?php
namespace Modules\Product;

use Core\Database;
use Modules\Product\Synonyms;
use PDO;

class Product
{
    public int $product_id;
    public int $store_id;
    public string $product_name;
    public ?string $description;
    public int $price;
    public int $stock;
    public ?string $main_image_path;
    public string $created_at;
    public string $updated_at;
    public ?string $deleted_at;
    public ?string $store_name = null;
    public ?string $category_name = null;
    public float $average_rating = 0.0;
    public int $review_count = 0;

    public function __construct(array $data)
    {
        $this->product_id = $data["product_id"];
        $this->store_id = $data["store_id"];
        $this->product_name = $data["product_name"];
        $this->description = $data["description"] ?? null;
        $this->price = (int) $data["price"];
        $this->stock = (int) $data["stock"];
        $this->main_image_path = $data["main_image_path"] ?? null;
        $this->created_at = $data["created_at"];
        $this->updated_at = $data["updated_at"];
        $this->deleted_at = $data["deleted_at"] ?? null;
        $this->store_name = $data["store_name"] ?? null;
        $this->category_name = $data["category_name"] ?? null;
        $this->average_rating = isset($data["average_rating"])
            ? (float) $data["average_rating"]
            : 0.0;
        $this->review_count = isset($data["review_count"])
            ? (int) $data["review_count"]
            : 0;
    }

    public static function findById(int $productId): ?Product
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT
                p.*,
                c.name as category_name
            FROM products p
            LEFT JOIN category_item ci ON p.product_id = ci.product_id
            LEFT JOIN categories c ON ci.category_id = c.category_id
            WHERE p.product_id = :product_id
            AND p.deleted_at IS NULL
        ");
        $stmt->execute(["product_id" => $productId]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new self($data);
    }

    public static function updateStock(
        int $productId,
        int $quantityToDecrease,
    ): bool {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "UPDATE products SET stock = stock - :quantity WHERE product_id = :product_id",
        );
        return $stmt->execute([
            "quantity" => $quantityToDecrease,
            "product_id" => $productId,
        ]);
    }

    public static function search(
        ?string $keyword,
        ?array $categoryIds,
        ?int $minPrice,
        ?int $maxPrice,
        int $page,
        int $limit,
        bool $advancedSearch = false,
    ): array {
        try {
            $redis = Database::getRedisInstance();
            $cacheKey = "product_search:" . md5(json_encode(func_get_args()));

            $cachedResult = $redis->get($cacheKey);

            if ($cachedResult) {
                $result = unserialize($cachedResult);
                $products = [];
                foreach ($result["data"] as $data) {
                    $products[] = new self((array) $data);
                }
                $result["data"] = $products;
                return $result;
            }
        } catch (\RedisException $e) {
            error_log(
                "Redis connection failed in Product::search: " .
                    $e->getMessage(),
            );
            $redis = null;
        }

        $pdo = Database::getInstance();
        $offset = ($page - 1) * $limit;

        $sql = "
            SELECT p.*, s.store_name
            FROM products p
            JOIN stores s ON p.store_id = s.store_id
        ";
        $countSql = "
            SELECT COUNT(DISTINCT p.product_id)
            FROM products p
            JOIN stores s ON p.store_id = s.store_id
        ";

        if (!empty($categoryIds)) {
            $joinClause =
                " JOIN category_item ci ON p.product_id = ci.product_id";
            $sql .= $joinClause;
            $countSql .= $joinClause;
        }

        $where = ["p.deleted_at IS NULL"];
        $params = [];

        if ($keyword) {
            if ($advancedSearch) {
                $searchTerms = Synonyms::getSynonyms($keyword);
                $keywordConditions = [];
                foreach ($searchTerms as $i => $term) {
                    $key = ":keyword_" . $i;
                    $keywordConditions[] = "p.product_name ILIKE " . $key;
                    $params[$key] = "%" . trim($term) . "%";
                }
                $where[] = "(" . implode(" OR ", $keywordConditions) . ")";
            } else {
                $where[] = "p.product_name ILIKE :keyword";
                $params[":keyword"] = "%$keyword%";
            }
        }

        if (!empty($categoryIds)) {
            $catPlaceholders = [];
            foreach ($categoryIds as $i => $id) {
                $key = ":cat_id_" . $i;
                $catPlaceholders[] = $key;
                $params[$key] = (int) $id;
            }
            $where[] =
                "ci.category_id IN (" . implode(", ", $catPlaceholders) . ")";
        }
        if ($minPrice !== null) {
            $where[] = "p.price >= :min_price";
            $params[":min_price"] = $minPrice;
        }
        if ($maxPrice !== null) {
            $where[] = "p.price <= :max_price";
            $params[":max_price"] = $maxPrice;
        }

        if (count($where) > 0) {
            $whereClause = " WHERE " . implode(" AND ", $where);
            $sql .= $whereClause;
            $countSql .= $whereClause;
        }

        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql .= " ORDER BY p.product_id ASC LIMIT :limit OFFSET :offset";
        $params[":limit"] = $limit;
        $params[":offset"] = $offset;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $productsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $products = [];
        foreach ($productsData as $data) {
            $products[] = new self($data);
        }

        $result = [
            "data" => $products,
            "total" => $total,
            "page" => $page,
            "limit" => $limit,
        ];

        if (isset($redis)) {
            // Product objects can be heavy, so we serialize the raw data
            $cacheableResult = $result;
            $cacheableResult["data"] = $productsData; // Cache raw array data
            $redis->setex($cacheKey, 300, serialize($cacheableResult)); // Cache for 5 minutes
        }

        return $result;
    }

    public static function findByStoreId(
        int $storeId,
        int $page = 1,
        int $limit = 8,
    ): array {
        $pdo = Database::getInstance();
        $offset = ($page - 1) * $limit;

        $sql = "
            SELECT p.*, s.store_name
            FROM products p
            JOIN stores s ON p.store_id = s.store_id
            WHERE p.store_id = :store_id AND p.deleted_at IS NULL
        ";
        $countSql = "
            SELECT COUNT(p.product_id)
            FROM products p
            WHERE p.store_id = :store_id AND p.deleted_at IS NULL
        ";

        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute([":store_id" => $storeId]);
        $total = (int) $countStmt->fetchColumn();

        $sql .= " ORDER BY p.product_id DESC LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":store_id" => $storeId,
            ":limit" => $limit,
            ":offset" => $offset,
        ]);
        $productsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $products = [];
        foreach ($productsData as $data) {
            $products[] = new self($data);
        }

        return [
            "data" => $products,
            "total" => $total,
            "page" => $page,
            "limit" => $limit,
        ];
    }
}
