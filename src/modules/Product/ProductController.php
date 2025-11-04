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

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $keyword = $_GET['keyword'] ?? null;
        $categoryIds = isset($_GET['categories']) && is_array($_GET['categories']) ? $_GET['categories'] : [];
        $minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (int)$_GET['min_price'] : null;
        $maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (int)$_GET['max_price'] : null;
        $advancedSearch = isset($_GET['advanced_search']);

        $productsData = Product::search($keyword, $categoryIds, $minPrice, $maxPrice, $page, $limit, $advancedSearch);

        $this->render('buyer/home.php', [
            'products' => $productsData['data'],
            'totalProducts' => $productsData['total'],
            'currentPage' => $productsData['page'],
            'limit' => $productsData['limit'],
            'categories' => $categories,
            'keyword' => $keyword,
            'selectedCategories' => $categoryIds,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'advancedSearch' => $advancedSearch,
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
        $categoryIds = [];
        
        // Handle both array and single category formats
        if (isset($_GET['categories']) && is_array($_GET['categories'])) {
            $categoryIds = array_map('intval', $_GET['categories']);
        } elseif (isset($_GET['category_id'])) {
            $categoryIds = [(int)$_GET['category_id']];
        }
        
        $minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (int)$_GET['min_price'] : null;
        $maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (int)$_GET['max_price'] : null;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $advancedSearch = isset($_GET['advanced_search']);

        $allowedLimits = [5, 10, 20, 30];
        if (!in_array($limit, $allowedLimits)) {
            $limit = 10;
        }

        $productsData = Product::search($keyword, $categoryIds, $minPrice, $maxPrice, $page, $limit, $advancedSearch);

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
