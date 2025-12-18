<?php
require_once 'Database.php';
require_once 'Product.php';

class ProductModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Додано сортування з Лаб 7
    public function getAll($sortField = 'created_at') {
        $allowed = ['name', 'price', 'created_at'];
        if (!in_array($sortField, $allowed)) {
            $sortField = 'created_at';
        }
        
        // Лаб 7: ORDER BY ... DESC
        $sql = "SELECT * FROM products ORDER BY $sortField DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function save($data) {
        $product = new Product($data); // Factory (спрощено)

        if ($product->id) {
            // UPDATE (Лаб 8) + поля з Лаб 7
            $sql = "UPDATE products SET name=:name, price=:price, description=:desc, category=:cat, contact_email=:email WHERE id=:id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':name' => $product->name,
                ':price' => $product->price,
                ':desc' => $product->description,
                ':cat' => $product->category,
                ':email' => $product->contact_email,
                ':id' => $product->id
            ]);
        } else {
            // INSERT (Лаб 7)
            $sql = "INSERT INTO products (name, price, description, category, contact_email) VALUES (:name, :price, :desc, :cat, :email)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':name' => $product->name,
                ':price' => $product->price,
                ':desc' => $product->description,
                ':cat' => $product->category,
                ':email' => $product->contact_email
            ]);
        }
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
}