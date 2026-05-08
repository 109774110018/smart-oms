<?php
/**
 * _navbar.php - Shared navigation bar included in all protected pages.
 * ITEL 203 - Smart Order Management System
 */
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Smart OMS' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:  #5B8DB8;
            --accent:   #C4874A;
            --sidebar:  #2C4A6E;
            --hover:    #3D7A5A;
            --text-dim: #aab0be;
            --card-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        body { font-family: 'DM Sans', sans-serif; background: #EFEFEF; }

        /* Sidebar */
        .sidebar {
            width: 250px; min-height: 100vh;
            background: var(--sidebar);
            position: fixed; top: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 100;
            transition: transform 0.3s;
        }
        .sidebar-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800; font-size: 1.4rem;
            color: #fff; padding: 1.5rem 1.5rem 1rem;
            letter-spacing: -0.5px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }
        .sidebar-brand span { color: var(--accent); }
        .sidebar-brand small { display: block; font-size: 0.65rem; color: var(--text-dim); font-weight: 400; font-family: 'DM Sans', sans-serif; letter-spacing: 1px; text-transform: uppercase; margin-top: 2px; }
        .nav-section-label { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1.5px; color: var(--text-dim); padding: 1rem 1.5rem 0.3rem; font-weight: 500; }
        .sidebar .nav-link {
            color: var(--text-dim); padding: 0.6rem 1.5rem;
            border-radius: 0; display: flex; align-items: center; gap: 0.7rem;
            font-size: 0.9rem; font-weight: 500;
            transition: all 0.15s;
            border-left: 3px solid transparent;
        }
        .sidebar .nav-link:hover { color: #fff; background: var(--hover); }
        .sidebar .nav-link.active { color: #fff; background: rgba(196,135,74,0.12); border-left-color: var(--accent); }
        .sidebar .nav-link i { font-size: 1rem; width: 20px; text-align: center; }
        .sidebar-footer {
            margin-top: auto; padding: 1.2rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.07);
        }
        .user-info { color: #fff; font-size: 0.85rem; margin-bottom: 0.5rem; }
        .user-info small { color: var(--text-dim); font-size: 0.75rem; display: block; }
        .btn-logout {
            width: 100%; background: var(--primary); color: #fff; border: none;
            border-radius: 8px; padding: 0.5rem; font-size: 0.85rem;
            transition: opacity 0.2s;
        }
        .btn-logout:hover { opacity: 0.85; color: #fff; }

        /* Main content */
        .main-content { margin-left: 250px; padding: 2rem; min-height: 100vh; }
        .page-header { margin-bottom: 1.5rem; }
        .page-header h1 { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.6rem; color: #5B8DB8; margin: 0; }
        .page-header p  { color: #888; margin: 0; font-size: 0.9rem; }

        /* Cards */
        .card { border: none; border-radius: 14px; box-shadow: var(--card-shadow); }
        .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; border-radius: 14px 14px 0 0 !important; padding: 1rem 1.25rem; font-family: 'Syne', sans-serif; font-weight: 700; }

        /* Status badges */
        .badge-pending    { background: #fff3cd; color: #856404; }
        .badge-processing { background: #cfe2ff; color: #084298; }
        .badge-completed  { background: #d1e7dd; color: #0a3622; }
        .badge-cancelled  { background: #f8d7da; color: #842029; }

        /* Tables */
        .table thead th { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.8px; color: #888; border-bottom: 2px solid #f0f0f0; }
        .table td { vertical-align: middle; font-size: 0.88rem; }

        /* Buttons */
        .btn-accent { background: var(--accent); color: #fff; border: none; border-radius: 8px; }
        .btn-accent:hover { background: #A36830; color: #fff; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 1rem; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        Smart<span>OMS</span>
        <small>Order Management System</small>
    </div>

    <div class="nav-section-label">Main</div>
    <nav class="nav flex-column">
        <a href="dashboard.php" class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
    </nav>

    <div class="nav-section-label">Management</div>
    <nav class="nav flex-column">
        <a href="customers.php" class="nav-link <?= $currentPage === 'customers' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Customers
        </a>
        <a href="orders.php" class="nav-link <?= $currentPage === 'orders' ? 'active' : '' ?>">
            <i class="bi bi-cart3"></i> Orders
        </a>
        <a href="reports.php" class="nav-link <?= $currentPage === 'reports' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line"></i> Reports
        </a>
        <a href="ml_dashboard.php" class="nav-link <?= $currentPage === 'ml_dashboard' ? 'active' : '' ?>">
            <i class="bi bi-cpu"></i> ML Dashboard
        </a>
    </nav>

    <?php if ($_SESSION['role'] === 'admin'): ?>
    <div class="nav-section-label">Admin</div>
    <nav class="nav flex-column">
        <a href="users.php" class="nav-link <?= $currentPage === 'users' ? 'active' : '' ?>">
            <i class="bi bi-shield-person"></i> Manage Users
        </a>
    </nav>
    <?php endif; ?>

    <div class="nav-section-label">Info</div>
    <nav class="nav flex-column">
        <a href="about.php" class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>">
            <i class="bi bi-info-circle"></i> About Project
        </a>
        <a href="developers.php" class="nav-link <?= $currentPage === 'developers' ? 'active' : '' ?>">
            <i class="bi bi-code-slash"></i> Developers
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <strong><?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?></strong>
            <small><?= ucfirst($_SESSION['role'] ?? 'staff') ?></small>
        </div>
        <button onclick="document.getElementById('logoutModal').style.display='flex'" class="btn btn-logout">
            <i class="bi bi-box-arrow-left me-1"></i>Logout
        </button>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:16px; padding:2rem; width:100%; max-width:360px; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.2);">
        <div style="width:60px;height:60px;background:#e8f0fa;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <i class="bi bi-box-arrow-right" style="font-size:1.6rem;color:#5B8DB8;"></i>
        </div>
        <h5 style="font-family:Syne,sans-serif;font-weight:800;margin-bottom:0.4rem;">Log Out</h5>
        <p style="color:#888;font-size:0.9rem;margin-bottom:1.5rem;">Are you sure you want to log out of SmartOMS?</p>
        <div style="display:flex;gap:0.75rem;justify-content:center;">
            <button onclick="document.getElementById('logoutModal').style.display='none'"
                    style="flex:1;padding:0.6rem;border:2px solid #ddd;border-radius:8px;background:#fff;font-weight:600;cursor:pointer;">
                Cancel
            </button>
            <a href="../logout.php"
               style="flex:1;padding:0.6rem;border:none;border-radius:8px;background:#5B8DB8;color:#fff;font-weight:600;cursor:pointer;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:0.4rem;">
                <i class="bi bi-box-arrow-right"></i> Yes, Log Out
            </a>
        </div>
    </div>
</div>
    </div>
</aside>

<div class="main-content">
