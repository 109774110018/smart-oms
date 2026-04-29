<?php
/**
 * User.php
 * Represents a system user / staff member.
 * ITEL 203 - Smart Order Management System
 */

require_once __DIR__ . '/Database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Fetch all users from the database. */
    public function getAllUsers(): array {
        $stmt = $this->db->query("SELECT id, username, full_name, role, created_at FROM users ORDER BY id");
        return $stmt->fetchAll();
    }

    /** Find a user by their username. */
    public function findByUsername(string $username): array|false {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }

    /** Find a user by their ID. */
    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT id, username, full_name, role, created_at FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Create a new user with a plain text password. */
    public function create(string $username, string $password, string $fullName, string $role = 'staff'): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO users (username, password, full_name, role) VALUES (:username, :password, :full_name, :role)"
        );
        return $stmt->execute([
            ':username'  => htmlspecialchars(strip_tags($username)),
            ':password'  => $password,
            ':full_name' => htmlspecialchars(strip_tags($fullName)),
            ':role'      => $role,
        ]);
    }

    /** Update an existing user's details. */
    public function update(int $id, string $username, string $fullName, string $role, string $newPassword = ''): bool {
        $params = [
            ':username'  => htmlspecialchars(strip_tags($username)),
            ':full_name' => htmlspecialchars(strip_tags($fullName)),
            ':role'      => $role,
            ':id'        => $id,
        ];

        if (!empty($newPassword)) {
            $params[':password'] = $newPassword;
            $stmt = $this->db->prepare(
                "UPDATE users SET username = :username, full_name = :full_name, role = :role, password = :password WHERE id = :id"
            );
        } else {
            $stmt = $this->db->prepare(
                "UPDATE users SET username = :username, full_name = :full_name, role = :role WHERE id = :id"
            );
        }

        return $stmt->execute($params);
    }

    /** Delete a user by ID. */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** Count total users. */
    public function countAll(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }
}
