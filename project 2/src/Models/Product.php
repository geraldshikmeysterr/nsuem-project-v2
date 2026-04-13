<?php
class Product {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): array {
        return $this->db->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
    }

    public function create(string $title, string $description, float $price, string $imageUrl): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO products (title, description, price, image_url) VALUES (:t, :d, :p, :i)"
        );
        return $stmt->execute([
            ':t' => $title,
            ':d' => $description,
            ':p' => $price,
            ':i' => $imageUrl,
        ]);
    }
}
