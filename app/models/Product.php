<?php
// app/repository/Product.php - Handles all Product-specific data logic
namespace App\models;

use \App\models\DBConnection;
use \PDO;

class Product {
    
    private PDO $db;

    // Dependency Injection: Inject the connection object here
    public function __construct(DBConnection $connection) {
        $this->db = $connection->getDb();
    }
    
    public function getProducts(): array {
        // Fetches product data using the injected PDO connection
        $stmt = $this->db->query("SELECT id, name, price FROM products ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function saveNewProduct(string $name, float $price): bool {
        // Use prepared statements to save data securely
        $stmt = $this->db->prepare("INSERT INTO products (name, price) VALUES (:name, :price)");
        return $stmt->execute([':name' => $name, ':price' => $price]);
    }

    public function updateProduct(int $id, string $name, float $price): bool {
        // Add a guard clause: If the ID is 0 or less, it's invalid.
        if ($id <= 0) {
            return false;
        }
        // Use prepared statements to update data securely
        $stmt = $this->db->prepare("UPDATE products SET name = :name, price = :price WHERE id = :id");
        return $stmt->execute([':id' => $id, ':name' => $name, ':price' => $price]);
    }

    public function deleteProduct(int $id): bool {
        // Add a guard clause: If the ID is 0 or less, it's invalid.
        if ($id <= 0) {
            return false;
        }

        // Use prepared statements to delete data securely
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");

        // Try to execute the query
        $success = $stmt->execute([':id' => $id]);

        // Check BOTH:
        // 1. That the query executed successfully ($success is true)
        // 2. That the number of rows it deleted is greater than 0
        return $success && $stmt->rowCount() > 0;
    }
}
