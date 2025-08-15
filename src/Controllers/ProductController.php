<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\ProductService;

class ProductController
{
    public function __construct(private ProductService $service = new ProductService()) {}

    public function index(): void
    {
        $categories = $this->service->getCategoriesWithCounts();

        require __DIR__ . '/../Views/Products/index.php';
    }

    public function apiProducts(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $catParam = $_GET['category'] ?? 'all';
        $categoryId = ($catParam !== 'all') ? (int)$catParam : null;
        $sort = $_GET['sort'] ?? 'price_asc';

        try {
            $products = $this->service->getProducts($categoryId, $sort);
            echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'error' => true,
                'message' => $e->getMessage(),
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}
