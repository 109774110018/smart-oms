<?php
/**
 * Order.php
 * Handles all CRUD operations for the orders transaction table.
 * Demonstrates JOIN queries between orders, customers, and users.
 * ITEL 203 - Smart Order Management System
 */

require_once __DIR__ . '/Database.php';

class Order {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Get all orders with JOIN: customer name + staff who created it.
     * This is the core transaction flow requirement.
     */
    public function getAllWithDetails(): array {
        $sql = "SELECT 
                    o.id           AS order_id,
                    o.product_name,
                    o.quantity,
                    o.unit_price,
                    o.total_amount,
                    o.status,
                    o.notes,
                    o.created_at,
                    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
                    c.email        AS customer_email,
                    u.full_name    AS created_by_name,
                    u.username     AS created_by_username,
                    c.id           AS customer_id
                FROM orders o
                JOIN customers c ON o.customer_id = c.id
                JOIN users u     ON o.created_by  = u.id
                ORDER BY o.created_at ASC";
        return $this->db->query($sql)->fetchAll();
    }

    /** Get a single order with full details. */
    public function findById(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT 
                o.*,
                CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
                c.email   AS customer_email,
                u.full_name AS created_by_name
             FROM orders o
             JOIN customers c ON o.customer_id = c.id
             JOIN users u     ON o.created_by  = u.id
             WHERE o.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Get all orders for a specific customer. */
    public function getByCustomer(int $customerId): array {
        $stmt = $this->db->prepare(
            "SELECT o.*, u.full_name AS created_by_name
             FROM orders o
             JOIN users u ON o.created_by = u.id
             WHERE o.customer_id = :customer_id
             ORDER BY o.created_at ASC"
        );
        $stmt->execute([':customer_id' => $customerId]);
        return $stmt->fetchAll();
    }

    /** Create a new order. */
    public function create(array $data, int $createdBy): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO orders (customer_id, product_name, quantity, unit_price, status, notes, created_by)
             VALUES (:customer_id, :product_name, :quantity, :unit_price, :status, :notes, :created_by)"
        );
        return $stmt->execute([
            ':customer_id'  => (int) $data['customer_id'],
            ':product_name' => $this->sanitize($data['product_name']),
            ':quantity'     => (int) $data['quantity'],
            ':unit_price'   => (float) $data['unit_price'],
            ':status'       => $data['status'] ?? 'pending',
            ':notes'        => $this->sanitize($data['notes'] ?? ''),
            ':created_by'   => $createdBy,
        ]);
    }

    /** Update an existing order. */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE orders
             SET customer_id  = :customer_id,
                 product_name = :product_name,
                 quantity     = :quantity,
                 unit_price   = :unit_price,
                 status       = :status,
                 notes        = :notes
             WHERE id = :id"
        );
        return $stmt->execute([
            ':customer_id'  => (int) $data['customer_id'],
            ':product_name' => $this->sanitize($data['product_name']),
            ':quantity'     => (int) $data['quantity'],
            ':unit_price'   => (float) $data['unit_price'],
            ':status'       => $data['status'],
            ':notes'        => $this->sanitize($data['notes'] ?? ''),
            ':id'           => $id,
        ]);
    }

    /** Delete an order by ID. */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM orders WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** Count total orders. */
    public function countAll(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }

    /** Count orders by status. */
    public function countByStatus(string $status): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM orders WHERE status = :status");
        $stmt->execute([':status' => $status]);
        return (int) $stmt->fetchColumn();
    }

    /** Get the total revenue from completed orders. */
    public function getTotalRevenue(): float {
        $result = $this->db->query(
            "SELECT SUM(total_amount) FROM orders WHERE status = 'completed'"
        )->fetchColumn();
        return (float) ($result ?? 0);
    }

    /** Get recent orders (for dashboard). */
    public function getRecent(int $limit = 5): array {
        $stmt = $this->db->prepare(
            "SELECT 
                o.id AS order_id,
                o.product_name,
                o.total_amount,
                o.status,
                o.created_at,
                CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
                u.full_name AS created_by_name
             FROM orders o
             JOIN customers c ON o.customer_id = c.id
             JOIN users u     ON o.created_by  = u.id
             ORDER BY o.created_at ASC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function sanitize(string $value): string {
        return htmlspecialchars(strip_tags(trim($value)));
    }
}
