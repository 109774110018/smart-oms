<?php
/**
 * Auth.php
 * Handles session-based authentication: login, logout, and access control.
 * ITEL 203 - Smart Order Management System
 */

require_once __DIR__ . '/User.php';

class Auth {
    private User $userModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new User();
    }

    /**
     * Attempt login. Returns true on success, false on failure.
     */
    public function login(string $username, string $password): bool {
        $user = $this->userModel->findByUsername($username);

        if ($user && $password === $user['password']) {
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);

            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['logged_in'] = true;

            return true;
        }
        return false;
    }

    /** Destroy session and log out. */
    public function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        header('Location: ' . $this->getLoginPath());
        exit;
    }

    /** Check if the user is logged in; redirect to login if not. */
    public function requireLogin(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header('Location: ' . $this->getLoginPath());
            exit;
        }
    }

    /** Check if the logged-in user is an admin. */
    public function isAdmin(): bool {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    /** Require admin role; redirect or die if not. */
    public function requireAdmin(): void {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            header('Location: ../pages/dashboard.php');
            exit;
        }
    }

    /** Returns the current logged-in user's ID. */
    public function getCurrentUserId(): int {
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    /** Returns current user's display name. */
    public function getCurrentUserName(): string {
        return $_SESSION['full_name'] ?? 'Unknown';
    }

    /** Returns current user's role. */
    public function getCurrentUserRole(): string {
        return $_SESSION['role'] ?? 'staff';
    }

    /** Resolve the correct path to login.php regardless of calling depth. */
    private function getLoginPath(): string {
        // Try to detect depth based on current file location
        $script = $_SERVER['SCRIPT_FILENAME'] ?? '';
        if (str_contains($script, '/pages/')) {
            return '../login.php';
        }
        return 'login.php';
    }
}
