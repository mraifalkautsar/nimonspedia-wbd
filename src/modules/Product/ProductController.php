<?php
namespace Modules\Product;

class ProductController
{
    private const VIEWS_PATH = __DIR__ . '/../../Views/';

    public function discover(): void
    {

        $this->render('buyer/products.php', []);
    }

    public function showProducts(): void
    {
        // You can fetch seller's products from DB here if needed
        $this->render('seller/products.php', []);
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
