<?php
declare(strict_types=1);

namespace App\Migration;

use App\Database\Database;
use PDO;
use Exception;

require __DIR__ . '/../../vendor/autoload.php';

try {
    $db = (new Database())->getConnection();

    $db->exec("DROP TABLE IF EXISTS products");
    $db->exec("DROP TABLE IF EXISTS categories");

    $db->exec("
    CREATE TABLE categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $db->exec("
    CREATE TABLE products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        created_at DATETIME NOT NULL,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $categoriesFile = __DIR__ . '/data/categories.json';

    if (!file_exists($categoriesFile)) {
        throw new Exception("Categories file not found: {$categoriesFile}");
    }

    $categoriesJson = file_get_contents($categoriesFile);
    $categories = json_decode($categoriesJson, true, 512, JSON_THROW_ON_ERROR);

    $insertCategory = $db->prepare("INSERT INTO categories (name) VALUES (:name)");

    foreach ($categories as $category) {
        $insertCategory->execute(['name' => $category]);
    }

    $categoryRows = $db->query("SELECT id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC);
    $categoryIdsMap = [];

    foreach ($categoryRows as $row) {
        $categoryIdsMap[$row['name']] = $row['id'];
    }

    $productsFile = __DIR__ . '/data/products.json';

    if (!file_exists($productsFile)) {
        throw new Exception("Products file not found: {$productsFile}");
    }

    $productsJson = file_get_contents($productsFile);
    $products = json_decode($productsJson, true, 512, JSON_THROW_ON_ERROR);

    $insertProduct = $db->prepare("
        INSERT INTO products (category_id, name, price, created_at)
        VALUES (:cid, :name, :price, :created)
    ");

    foreach ($products as $product) {
        if (!isset($categoryIdsMap[$product['category']])) {
            throw new Exception("Unknown category: {$product['category']}");
        }

        $insertProduct->execute([
            'cid' => $categoryIdsMap[$product['category']],
            'name' => $product['name'],
            'price' => $product['price'],
            'created' => $product['created_at']
        ]);
    }

    echo "Migration complete.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
