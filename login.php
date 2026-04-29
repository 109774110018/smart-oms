<?php
/**
 * login.php - Authentication Entry Point
 * ITEL 203 - Smart Order Management System
 */

session_start();
if (!empty($_SESSION['logged_in'])) {
    header('Location: pages/dashboard.php');
    exit;
}

require_once 'classes/Auth.php';

$auth  = new Auth();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } elseif ($auth->login($username, $password)) {
        header('Location: pages/dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Smart OMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #5B8DB8;
            --accent:  #C4874A;
            --light:   #f5f5f5;
            --card-bg: #ffffff;
        }
        body {
            background: linear-gradient(135deg, #3a5a78 0%, #2C4A6E 50%, #2e5c44 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'DM Sans', sans-serif;
        }
        .login-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
            width: 100%;
            max-width: 420px;
        }
        .brand-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--primary);
            letter-spacing: -1px;
        }
        .brand-dot { color: var(--accent); }
        .subtitle { color: #888; font-size: 0.9rem; }
        .form-label { font-weight: 500; font-size: 0.85rem; color: #555; }
        .form-control {
            border-radius: 10px;
            border: 2px solid #eee;
            padding: 0.65rem 1rem;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(233,69,96,0.1);
        }
        .btn-login {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            width: 100%;
            transition: opacity 0.2s, transform 0.1s;
        }
        .btn-login:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }
        .divider {
            text-align: center;
            color: #ccc;
            font-size: 0.8rem;
            margin: 1.2rem 0;
            position: relative;
        }
        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: #eee;
        }
        .divider::before { left: 0; }
        .divider::after  { right: 0; }
        .default-creds {
            background: #f8f9fa;
            border-left: 3px solid var(--accent);
            border-radius: 0 8px 8px 0;
            padding: 0.6rem 0.9rem;
            font-size: 0.8rem;
            color: #666;
        }
        .default-creds code { color: var(--accent); font-weight: 700; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <div class="brand-title">Smart<span class="brand-dot">OMS</span></div>
        <div class="subtitle">Order Management System</div>
        <div class="subtitle mt-1">Sign in to continue</div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="mb-3">
            <label for="username" class="form-label">USERNAME</label>
            <div class="input-group">
                <span class="input-group-text" style="border-radius:10px 0 0 10px; border:2px solid #eee; border-right:0; background:#fafafa;">
                    <i class="bi bi-person text-muted"></i>
                </span>
                <input type="text" class="form-control" id="username" name="username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       placeholder="Enter username" required autofocus
                       style="border-radius:0 10px 10px 0;">
            </div>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label">PASSWORD</label>
            <div class="input-group">
                <span class="input-group-text" style="border-radius:10px 0 0 10px; border:2px solid #eee; border-right:0; background:#fafafa;">
                    <i class="bi bi-lock text-muted"></i>
                </span>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Enter password" required
                       style="border-radius:0; border-right:0;">
                <span class="input-group-text" id="togglePassword"
                      style="border-radius:0 10px 10px 0; border:2px solid #eee; border-left:0; background:#fafafa; cursor:pointer;">
                    <i class="bi bi-eye text-muted" id="toggleIcon"></i>
                </span>
            </div>
        </div>
        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
    </form>

    <div class="divider">default credentials</div>
    <div class="default-creds">
        <strong>Username:</strong> <code>admin</code> &nbsp;|&nbsp;
        <strong>Password:</strong> <code>password</code>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const input = document.getElementById('password');
    const icon  = document.getElementById('toggleIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
});
</script>
</body>
</html>
