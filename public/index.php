<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ProductController;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

switch ($uri) {
    case '/':
    case '/products':
        (new ProductController())->index();
        break;

    case '/api/products':
        (new ProductController())->apiProducts();
        break;

    default:
        http_response_code(404);
        echo '404 Not Found';
}
