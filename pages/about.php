<?php
/**
 * about.php - About the project page.
 * ITEL 203 - Smart Order Management System
 */

require_once '../classes/Auth.php';
$auth = new Auth();
$auth->requireLogin();

$pageTitle = 'About – Smart OMS';
include '_navbar.php';
?>

<div class="page-header">
    <h1><i class="bi bi-info-circle me-2" style="color:#C4874A;"></i>About This Project</h1>
    <p>Group Performance Task #2 – ITEL 203: Web Systems and Technologies</p>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-lightbulb me-2" style="color:#C4874A;"></i>Project Overview</div>
            <div class="card-body">
                <p>The <strong>Smart Order Management System (Smart OMS)</strong> is a secure, web-based application developed to help a small business digitally manage its customer records and order transactions.</p>
                <p>The system eliminates manual recording by providing a centralized platform where staff can log in, manage customer data, create orders, and generate reports — all with full accountability on who performed each action.</p>
                <hr>
                <h6 class="fw-bold">Problems Solved</h6>
                <ul>
                    <li>Lost customer records → stored securely in MySQL database</li>
                    <li>Confusion in tracking orders → structured order management with statuses</li>
                    <li>No accountability → every record is linked to the staff who created it</li>
                </ul>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-diagram-3 me-2" style="color:#C4874A;"></i>Database Structure</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3" style="background:#fff8f0; border-left:4px solid #C4874A;">
                            <strong>users</strong><br>
                            <small class="text-muted">id, username, password (hashed), full_name, role, created_at</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3" style="background:#f0f4ff; border-left:4px solid #4361ee;">
                            <strong>customers</strong><br>
                            <small class="text-muted">id, first_name, last_name, email, phone, address, created_by (FK→users), created_at</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3" style="background:#f0fff4; border-left:4px solid #2ecc71;">
                            <strong>orders</strong><br>
                            <small class="text-muted">id, customer_id (FK→customers), product_name, quantity, unit_price, total_amount, status, created_by (FK→users)</small>
                        </div>
                    </div>
                </div>
                <div class="mt-3 p-3 rounded-3" style="background:#f8f9fa; font-family:monospace; font-size:0.85rem;">
                    users <span style="color:#C4874A;">→</span> customers (one-to-many)<br>
                    users <span style="color:#C4874A;">→</span> orders (one-to-many: created_by)<br>
                    customers <span style="color:#C4874A;">→</span> orders (one-to-many)
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-code-slash me-2" style="color:#C4874A;"></i>OOP Class Structure</div>
            <div class="card-body">
                <div class="row g-2">
                    <?php
                    $classes = [
                        ['Database.php',  'Singleton PDO connection manager',          '#C4874A'],
                        ['User.php',      'CRUD operations for staff accounts',        '#4361ee'],
                        ['Auth.php',      'Session-based login, logout, access control','#f39c12'],
                        ['Customer.php',  'CRUD for the customer entity table',        '#2ecc71'],
                        ['Order.php',     'CRUD + JOIN queries for transactions',      '#9b59b6'],
                    ];
                    foreach ($classes as [$file, $desc, $color]):
                    ?>
                    <div class="col-12">
                        <div class="d-flex align-items-center gap-3 p-2 rounded-3" style="background:#f8f9fa;">
                            <span class="badge" style="background:<?= $color ?>; font-family:monospace; font-size:0.85rem;"><?= $file ?></span>
                            <span class="text-muted small"><?= $desc ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-tools me-2" style="color:#C4874A;"></i>Technologies Used</div>
            <div class="card-body">
                <?php
                $techs = [
                    ['PHP 8+',        'bi-filetype-php', '#8892bf'],
                    ['MySQL',         'bi-database',     '#00758f'],
                    ['Bootstrap 5.3', 'bi-bootstrap',    '#7952b3'],
                    ['HTML5 / CSS3',  'bi-code',         '#e34c26'],
                    ['JavaScript',    'bi-braces',       '#f7df1e'],
                    ['VS Code',       'bi-pencil-square','#007acc'],
                    ['GitHub',        'bi-github',       '#24292e'],
                    ['InfinityFree',  'bi-cloud-upload', '#3498db'],
                ];
                foreach ($techs as [$name, $icon, $color]):
                ?>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi <?= $icon ?> fs-5" style="color:<?= $color ?>;"></i>
                    <span><?= $name ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-check2-all me-2" style="color:#C4874A;"></i>Features Implemented</div>
            <div class="card-body">
                <?php
                $features = [
                    'Secure login with password hashing',
                    'Session-based authentication',
                    'Full CRUD – Customers',
                    'Full CRUD – Orders',
                    'Full CRUD – Users (Admin)',
                    'One-to-Many DB relationships',
                    'JOIN queries in Reports',
                    'Transaction flow tracking',
                    'Input validation & sanitization',
                    'Role-based access control',
                    'Bootstrap 5 responsive UI',
                    'Online deployment',
                ];
                foreach ($features as $f):
                ?>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-check-circle-fill" style="color:#3aad63;"></i>
                    <span class="small"><?= $f ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include '_footer.php'; ?>
