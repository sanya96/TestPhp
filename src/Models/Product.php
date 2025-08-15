<?php
declare(strict_types=1);

namespace App\Models;

use App\Database\Database;
use PDO;

class Product {
    private PDO $conn;

    public function __construct() {
        $this->conn = (new Database())->getConnection();
    }

    public function all(): array {
        $stmt = $this->conn->query("SELECT * FROM products");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function byCategory(int $categoryId): array {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE category_id = :cid");
        $stmt->execute(['cid' => $categoryId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function sorted(array $products, string $sort): array {
        return match($sort) {
            'price_asc' => $this->sortByPriceAsc($products),
            'name_asc' => $this->sortByNameAsc($products),
            'date_desc' => $this->sortByDateDesc($products),
            default => $products,
        };
    }

    private function sortByPriceAsc(array $products): array {
        usort($products, fn($a,$b)=>$a['price']<=>$b['price']);

        return $products;
    }

    private function sortByNameAsc(array $products): array {
        usort($products, fn($a,$b)=>strcmp($a['name'],$b['name']));

        return $products;
    }

    private function sortByDateDesc(array $products): array {
        usort($products, fn($a,$b)=>strtotime($b['created_at'])-strtotime($a['created_at']));

        return $products;
    }
}
