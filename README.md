# Products MVC Project

## Overview

This project is a simple product catalog built with **PHP**, **PDO**, and **Bootstrap 5**, following the **MVC pattern**. It features:

- Categories and products stored in **MySQL**.
- Products loaded dynamically via **AJAX** without a separate API endpoint.
- Sorting products by price, name, or date.
- Modal popup for product details.
- Auto-loaded classes via **Composer PSR-4**.
- Database configuration centralized in a config file (`src/Database/config.php`).
- Migration uses **JSON files** (`src/Migration/data/categories.json` and `src/Migration/data/products.json`) as data sources.

---

## Project Structure

```
project/
├─ public/
│  ├─ index.php          # Entry point for the app (handles both page load and AJAX)
│  ├─ assets/
│  │  ├─ js/main.js      # AJAX + dynamic product rendering
│  │  └─ js/modal.js     # Product modal logic
├─ src/
│  ├─ Controllers/
│  │  └─ ProductController.php
│  ├─ Models/
│  │  ├─ Product.php
│  │  └─ Category.php
│  ├─ Database/
│  │  ├─ Database.php    # Database connection using config
│  │  └─ config.php      # Database configuration constants
│  ├─ Migration/
│  │  ├─ migrate.php     # Migration script that reads from JSON files
│  │  └─ data/
│  │     ├─ categories.json # Sample categories data
│  │     └─ products.json   # Sample products data
│  ├─ Services/
   │  └─ ProductService.php # Product service
│  └─ Views/
│     └─ Products/
│        └─ index.php
├─ vendor/               # Composer dependencies
├─ composer.json
└─ README.md
```

---

## Database Setup

1. Configure your database in `src/Database/config.php` and ensure `Database.php` uses these constants.
2. Prepare your JSON data files (`src/Migration/data/categories.json` and `src/Migration/data/products.json`) with sample data.
3. Run the migration to create tables and insert sample data:

```bash
php src/Migration/migrate.php
```

This will create **categories** and **products** tables and populate them from the JSON sources.

---

## Usage

- Open `public/index.php` in your browser.
- Click on categories to filter products.
- Use the **Sort by** dropdown to sort products by price, name, or newest.
- Click **Buy** on any product to see the modal popup.

### Notes on AJAX

- AJAX requests are sent to the **same entry point** with the query parameter `ajax=1`.
- Example URL: `index.php?ajax=1&category=2&sort=price_asc`
- The `ProductController` checks for `ajax=1` and returns JSON data for products.

---

## ProductService

The `ProductService` is a service class responsible for interacting with the product data in the database. It provides methods to retrieve, filter, and manipulate product records without directly coupling your controllers or views to the database logic.

### Location
`src/Services/ProductService.php`

### Example Usage

```php
use App\Services\ProductService;
use App\Database\Database;

$db = (new Database())->getConnection();
$productService = new ProductService($db);
```

## Frontend

- Uses **Bootstrap 5** for layout and styling.
- Products are dynamically rendered inside `#products` container.
- Modal functionality is handled in `assets/js/modal.js`.

---

## Composer Autoload

- Classes are auto-loaded using PSR-4 (`App\` namespace).
- Ensure you run:

```bash
composer dump-autoload
```
