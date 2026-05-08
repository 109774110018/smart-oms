<?php
/**
 * dashboard.php - Main dashboard with summary cards and recent orders.
 * ITEL 203 - Smart Order Management System
 */

require_once '../classes/Auth.php';
require_once '../classes/Customer.php';
require_once '../classes/Order.php';
require_once '../classes/User.php';

$auth = new Auth();
$auth->requireLogin();

$customerModel = new Customer();
$orderModel    = new Order();
$userModel     = new User();

$totalCustomers  = $customerModel->countAll();
$totalOrders     = $orderModel->countAll();
$totalUsers      = $userModel->countAll();
$totalRevenue    = $orderModel->getTotalRevenue();
$pendingOrders   = $orderModel->countByStatus('pending');
$completedOrders = $orderModel->countByStatus('completed');
$recentOrders    = $orderModel->getRecent(5);

$pageTitle = 'Dashboard – Smart OMS';
include '_navbar.php';
?>

<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1><i class="bi bi-grid-1x2 me-2" style="color:#C4874A;"></i>Dashboard</h1>
        <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong> · <?= date('l, F j, Y') ?></p>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#fff0f3;">
                    <i class="bi bi-people-fill fs-3" style="color:#C4874A;"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold" style="font-family:Syne,sans-serif;"><?= $totalCustomers ?></div>
                    <div class="text-muted small">Total Customers</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#f0f4ff;">
                    <i class="bi bi-cart-check-fill fs-3" style="color:#4361ee;"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold" style="font-family:Syne,sans-serif;"><?= $totalOrders ?></div>
                    <div class="text-muted small">Total Orders</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#f0fff4;">
                    <i class="bi bi-cash-coin fs-3" style="color:#3aad63;"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold" style="font-family:Syne,sans-serif;">₱<?= number_format($totalRevenue, 0) ?></div>
                    <div class="text-muted small">Total Revenue</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:#fff8f0;">
                    <i class="bi bi-hourglass-split fs-3" style="color:#f39c12;"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold" style="font-family:Syne,sans-serif;"><?= $pendingOrders ?></div>
                    <div class="text-muted small">Pending Orders</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2" style="color:#C4874A;"></i>Recent Orders</span>
        <a href="orders.php" class="btn btn-sm btn-accent">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Product</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">No orders yet.</td></tr>
                    <?php else: ?>
                        <?php $rowNum = 0; foreach ($recentOrders as $order): $rowNum++; ?>
                        <tr>
                            <td><strong>#<?= $rowNum ?></strong></td>
                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td><?= htmlspecialchars($order['product_name']) ?></td>
                            <td>₱<?= number_format($order['total_amount'], 2) ?></td>
                            <td>
                                <span class="badge badge-<?= $order['status'] ?> px-2 py-1" style="border-radius:6px; font-size:0.75rem;">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($order['created_by_name']) ?></td>
                            <td class="text-muted"><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '_footer.php'; ?>
