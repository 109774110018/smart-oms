<?php
/**
 * Customer.php
 * Handles all CRUD operations for the customers entity.
 * ITEL 203 - Smart Order Management System
 */

require_once __DIR__ . '/Database.php';

class Customer {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Get all customers with the name of the staff who created each. */
    public function getAllWithCreator(): array {
        $sql = "SELECT c.*, 
                       u.full_name AS created_by_name,
                       COUNT(o.id) AS order_count
                FROM customers c
                JOIN users u ON c.created_by = u.id
                LEFT JOIN orders o ON o.customer_id = c.id
                GROUP BY c.id
                ORDER BY c.created_at ASC";
        return $this->db->query($sql)->fetchAll();
    }

    /** Get a single customer by ID. */
    public function findById(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT c.*, u.full_name AS created_by_name
             FROM customers c
             JOIN users u ON c.created_by = u.id
             WHERE c.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Create a new customer record. */
    public function create(array $data, int $createdBy): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO customers (first_name, last_name, email, phone, address, created_by)
             VALUES (:first_name, :last_name, :email, :phone, :address, :created_by)"
        );
        return $stmt->execute([
            ':first_name' => $this->sanitize($data['first_name']),
            ':last_name'  => $this->sanitize($data['last_name']),
            ':email'      => $this->sanitize($data['email']),
            ':phone'      => $this->sanitize($data['phone'] ?? ''),
            ':address'    => $this->sanitize($data['address'] ?? ''),
            ':created_by' => $createdBy,
        ]);
    }

    /** Update an existing customer. */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE customers
             SET first_name = :first_name,
                 last_name  = :last_name,
                 email      = :email,
                 phone      = :phone,
                 address    = :address
             WHERE id = :id"
        );
        return $stmt->execute([
            ':first_name' => $this->sanitize($data['first_name']),
            ':last_name'  => $this->sanitize($data['last_name']),
            ':email'      => $this->sanitize($data['email']),
            ':phone'      => $this->sanitize($data['phone'] ?? ''),
            ':address'    => $this->sanitize($data['address'] ?? ''),
            ':id'         => $id,
        ]);
    }

    /** Delete a customer by ID. */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM customers WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** Count total customers. */
    public function countAll(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    }

    /** Search customers by name or email. */
    public function search(string $keyword): array {
        $kw = '%' . $keyword . '%';
        $stmt = $this->db->prepare(
            "SELECT c.*, u.full_name AS created_by_name
             FROM customers c
             JOIN users u ON c.created_by = u.id
             WHERE c.first_name LIKE :kw OR c.last_name LIKE :kw OR c.email LIKE :kw
             ORDER BY c.created_at ASC"
        );
        $stmt->execute([':kw' => $kw]);
        return $stmt->fetchAll();
    }

    private function sanitize(string $value): string {
        return htmlspecialchars(strip_tags(trim($value)));
    }
}
