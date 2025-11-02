<?php
namespace Modules\Product;

use Core\Database;
use Modules\Category\Category;
use Modules\Product\Product;
use Modules\Store\Store;

class ProductController
{
    private const VIEWS_PATH = __DIR__ . '/../../Views/';

    public function index(): void
    {
        $categories = Category::getAll();

        $page = 1;
        $limit = 10;
        $keyword = $_GET['keyword'] ?? null;

        $productsData = Product::search($keyword, null, null, null, $page, $limit);

        $this->render('buyer/home.php', [
            'products' => $productsData['data'],
            'totalProducts' => $productsData['total'],
            'currentPage' => $productsData['page'],
            'limit' => $productsData['limit'],
            'categories' => $categories,
            'keyword' => $keyword,
        ]);
    }

    public function showProducts(): void
    {
        $this->render('seller/products.php', []);
    }

    public function search(): void
    {
        header('Content-Type: application/json');

        $keyword = $_GET['keyword'] ?? null;
        $categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
        $minPrice = isset($_GET['min_price']) ? (int)$_GET['min_price'] : null;
        $maxPrice = isset($_GET['max_price']) ? (int)$_GET['max_price'] : null;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

        $allowedLimits = [5, 10, 20, 30];
        if (!in_array($limit, $allowedLimits)) {
            $limit = 10;
        }

        $productsData = Product::search($keyword, $categoryId, $minPrice, $maxPrice, $page, $limit);

        echo json_encode($productsData);
    }

    public function show(int $productId): void
    {
        $product = Product::findById($productId);

        if (!$product) {
            // TO DO : Handle product not found, redirect to 404 or home
            header('Location: /');
            exit();
        }

        $store = Store::findById($product->store_id);

        if (!$store) {
            header('Location: /');
            exit();
        }

        $this->render('buyer/product-detail.php', [
            'product' => $product,
            'store' => $store,
        ]);
    }

    private function render(string $viewFile, array $vars = []): void
    {
        $viewPath = self::VIEWS_PATH . ltrim($viewFile, '/');
        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo 'View not found: ' . htmlspecialchars($viewPath);
            exit;
        }
        extract($vars, EXTR_SKIP);
        require $viewPath;
    }
}
