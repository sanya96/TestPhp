<?php
declare(strict_types=1);

namespace App\Models;

use App\Database\Database;
use PDO;

class Category {
    private PDO $conn;

    public function __construct() {
        $this->conn = (new Database())->getConnection();
    }

    public function allWithCounts(): array {
        $stmt = $this->conn->query("
            SELECT c.id, c.name, COUNT(p.id) AS count
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id
            GROUP BY c.id
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
