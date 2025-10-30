<?php
namespace Modules\Store;

use Core\Database;
use PDO;

class Store
{
    public int $store_id;
    public int $user_id;
    public string $store_name;
    public ?string $store_description;
    public ?string $store_logo_path;
    public int $balance;
    public string $created_at;
    public string $updated_at;

    public function __construct(array $data)
    {
        $this->store_id = $data["store_id"];
        $this->user_id = $data["user_id"];
        $this->store_name = $data["store_name"];
        $this->store_description = $data["store_description"] ?? null;
        $this->store_logo_path = $data["store_logo_path"] ?? null;
        $this->balance = (int) $data["balance"];
        $this->created_at = $data["created_at"];
        $this->updated_at = $data["updated_at"];
    }

    public static function findById(int $storeId): ?Store
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT * FROM stores WHERE store_id = :store_id",
        );
        $stmt->execute(["store_id" => $storeId]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new self($data);
    }

    public static function updateBalance(int $storeId, int $amountToAdd): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "UPDATE stores SET balance = balance + :amount WHERE store_id = :store_id",
        );
        return $stmt->execute([
            "amount" => $amountToAdd,
            "store_id" => $storeId,
        ]);
    }
}
