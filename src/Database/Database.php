<?php
declare(strict_types=1);

namespace App\Database;

use PDO;
use RuntimeException;

class Database
{
    private ?PDO $connection = null;

    public function getConnection(): PDO
    {
        if ($this->connection !== null) {
            return $this->connection;
        }

        $configPath = __DIR__ . '/config.php';

        if (!is_file($configPath)) {
            throw new RuntimeException('DB config not found: ' . $configPath);
        }

        $config = require $configPath;

        $sourceName = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['dbname'],
            $config['charset'] ?? 'utf8mb4'
        );

        $this->connection = new PDO($sourceName, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        return $this->connection;
    }
}
