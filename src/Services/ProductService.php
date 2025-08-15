<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use App\Models\Product;

class ProductService
{
    public function __construct(
        private Category $categoryModel = new Category(),
        private Product $productModel = new Product()
    ) {}

    public function getCategoriesWithCounts(): array
    {
        return $this->categoryModel->allWithCounts();
    }

    public function getProducts(?int $categoryId, string $sort): array
    {
        $products = $categoryId !== null
            ? $this->productModel->byCategory($categoryId)
            : $this->productModel->all();

        return $this->productModel->sorted($products, $sort);
    }
}
