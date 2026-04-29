<?php
/**
 * reports.php - Reports page showing JOIN results.
 * ITEL 203 - Smart Order Management System
 */

require_once '../classes/Auth.php';
require_once '../classes/Order.php';
require_once '../classes/Customer.php';

$auth = new Auth();
$auth->requireLogin();

$orderModel    = new Order();
$customerModel = new Customer();

$allOrders   = $orderModel->getAllWithDetails();
$allCustomers = $customerModel->getAllWithCreator();

// Summary by status
$statusCounts = ['pending' => 0, 'processing' => 0, 'completed' => 0, 'cancelled' => 0];
$totalRevenue = 0;
foreach ($allOrders as $o) {
    $statusCounts[$o['status']] = ($statusCounts[$o['status']] ?? 0) + 1;
    if ($o['status'] === 'completed') $totalRevenue += $o['total_amount'];
}

$pageTitle = 'Reports – Smart OMS';
include '_navbar.php';
?>

<div class="page-header">
    <h1><i class="bi bi-bar-chart-line me-2" style="color:#C4874A;"></i>Reports</h1>
    <p>Transaction reports showing linked data via JOIN queries.</p>
</div>

<!-- Summary Row -->
<div class="row g-3 mb-4">
    <?php
    $statInfo = [
        'pending'    => ['color' => '#c98a10', 'bg' => '#fff8f0', 'icon' => 'hourglass-split'],
        'processing' => ['color' => '#4a6abf', 'bg' => '#f0f4ff', 'icon' => 'arrow-repeat'],
        'completed'  => ['color' => '#3aad63', 'bg' => '#f0fff4', 'icon' => 'check-circle'],
        'cancelled'  => ['color' => '#C4874A', 'bg' => '#fff0f3', 'icon' => 'x-circle'],
    ];
    foreach ($statusCounts as $status => $count):
        $info = $statInfo[$status];
    ?>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background:<?= $info['bg'] ?>;">
                    <i class="bi bi-<?= $info['icon'] ?> fs-3" style="color:<?= $info['color'] ?>;"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold" style="font-family:Syne,sans-serif;"><?= $count ?></div>
                    <div class="text-muted small"><?= ucfirst($status) ?> Orders</div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Main Report Table: ORDER ID | CUSTOMER NAME | PRODUCT | CREATED BY -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-table me-2" style="color:#C4874A;"></i>
        Order–Customer–Staff Report (JOIN Query)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Customer Email</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allOrders)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">No records found.</td></tr>
                    <?php else: ?>
                        <?php $rowNum = 0; foreach ($allOrders as $o): $rowNum++; ?>
                        <tr>
                            <td><strong>#<?= $rowNum ?></strong></td>
                            <td><?= htmlspecialchars($o['customer_name']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($o['customer_email']) ?></td>
                            <td><?= htmlspecialchars($o['product_name']) ?></td>
                            <td><?= $o['quantity'] ?></td>
                            <td><strong>₱<?= number_format($o['total_amount'], 2) ?></strong></td>
                            <td>
                                <span class="badge badge-<?= $o['status'] ?> px-2 py-1" style="border-radius:6px;">
                                    <?= ucfirst($o['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($o['created_by_name']) ?></td>
                            <td class="text-muted"><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot style="background:#f8f9fa;">
                    <tr>
                        <td colspan="5" class="text-end fw-bold">Total Completed Revenue:</td>
                        <td colspan="4"><strong style="color:#3aad63;">₱<?= number_format($totalRevenue, 2) ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Customer Order Count Report -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-people me-2" style="color:#C4874A;"></i>
        Customer Order Summary
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Total Orders</th>
                        <th>Added By</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rowNum = 0; foreach ($allCustomers as $c): $rowNum++; ?>
                    <tr>
                        <td><strong>#<?= $rowNum ?></strong></td>
                        <td><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($c['email']) ?></td>
                        <td><span class="badge bg-primary"><?= $c['order_count'] ?></span></td>
                        <td><?= htmlspecialchars($c['created_by_name']) ?></td>
                        <td class="text-muted"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '_footer.php'; ?>
