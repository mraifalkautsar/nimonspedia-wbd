<?php
namespace Modules\Product;

use Core\Database;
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
    }

    public static function findById(int $productId): ?Product
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT * FROM products WHERE product_id = :product_id AND deleted_at IS NULL",
        );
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
}
