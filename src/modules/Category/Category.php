<?php
namespace Modules\Category;

use Core\Database;
use PDO;

class Category
{
    public int $category_id;
    public string $name;

    public function __construct(array $data)
    {
        $this->category_id = $data['category_id'];
        $this->name = $data['name'];
    }

    public static function getAll(): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
        $categoriesData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $categories = [];
        foreach ($categoriesData as $data) {
            $categories[] = new self($data);
        }
        return $categories;
    }
}
