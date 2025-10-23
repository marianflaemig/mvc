<?php
// app/db/DBConnection.php - Handles the single PDO connection
namespace App\models;

// Use \ to access global PHP classes
use \PDO;
use \PDOException;

class DBConnection {
    private PDO $db;

    public function __construct(array $db_config) {
        $dsn = "mysql:host={$db_config['host']};dbname={$db_config['db']};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            // Establishes the connection and saves it to the property
            $this->db = new PDO($dsn, $db_config['user'], $db_config['password'], $options);
        } catch (\PDOException $e) {
            // Stop execution on failure (in a real app, this should log and show a user-friendly error)
            die("Database connection failed: " . $e->getMessage());
        }
    }

    /**
     * @return PDO The active database connection instance.
     */
    public function getDb(): PDO {
        return $this->db;
    }
}