<?php
/**
 * orders.php - Full CRUD for Orders (Transaction Table).
 * Demonstrates JOIN: Order ID | Customer Name | Product | Created By
 * ITEL 203 - Smart Order Management System
 */

require_once '../classes/Auth.php';
require_once '../classes/Order.php';
require_once '../classes/Customer.php';

$auth      = new Auth();
$auth->requireLogin();
$model     = new Order();
$custModel = new Customer();
$userId    = $auth->getCurrentUserId();
$message   = '';
$msgType   = 'success';

// ── CREATE ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $required = ['customer_id','product_name','quantity','unit_price'];
    $valid = true;
    foreach ($required as $f) { if (empty($_POST[$f])) { $valid = false; break; } }

    if ($valid && (int)$_POST['quantity'] > 0 && (float)$_POST['unit_price'] > 0) {
        if ($model->create($_POST, $userId)) {
            $message = 'Order created successfully!';
        } else {
            $message = 'Error creating order.'; $msgType = 'danger';
        }
    } else {
        $message = 'Please fill in all required fields correctly.'; $msgType = 'danger';
    }
}

// ── UPDATE ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id && !empty($_POST['product_name']) && (int)$_POST['quantity'] > 0) {
        if ($model->update($id, $_POST)) {
            $message = 'Order updated successfully!';
        } else {
            $message = 'Error updating order.'; $msgType = 'danger';
        }
    } else {
        $message = 'Invalid data.'; $msgType = 'danger';
    }
}

// ── DELETE ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id && $model->delete($id)) {
        $message = 'Order deleted.';
    } else {
        $message = 'Error deleting order.'; $msgType = 'danger';
    }
}

$orders    = $model->getAllWithDetails();
$customers = $custModel->getAllWithCreator();
$pageTitle = 'Orders – Smart OMS';
include '_navbar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-cart3 me-2" style="color:#C4874A;"></i>Orders</h1>
        <p>Track all customer orders and transaction records.</p>
    </div>
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addOrderModal">
        <i class="bi bi-plus-lg me-1"></i>New Order
    </button>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?= $msgType ?> alert-dismissible fade show">
        <?= htmlspecialchars($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <i class="bi bi-receipt me-2" style="color:#C4874A;"></i>
        Transaction Log <span class="badge bg-secondary ms-1"><?= count($orders) ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="10" class="text-center text-muted py-4">No orders yet.</td></tr>
                    <?php else: ?>
                        <?php $rowNum = 0; foreach ($orders as $o): $rowNum++; ?>
                        <tr>
                            <td><strong>#<?= $rowNum ?></strong></td>
                            <td><?= htmlspecialchars($o['customer_name']) ?></td>
                            <td><?= htmlspecialchars($o['product_name']) ?></td>
                            <td><?= $o['quantity'] ?></td>
                            <td>₱<?= number_format($o['unit_price'], 2) ?></td>
                            <td><strong>₱<?= number_format($o['total_amount'], 2) ?></strong></td>
                            <td>
                                <span class="badge badge-<?= $o['status'] ?> px-2 py-1" style="border-radius:6px;">
                                    <?= ucfirst($o['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($o['created_by_name']) ?></td>
                            <td class="text-muted"><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1"
                                    onclick="openEditModal(<?= htmlspecialchars(json_encode($o)) ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete(<?= $o['order_id'] ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ADD ORDER MODAL -->
<div class="modal fade" id="addOrderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <form method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" style="font-family:Syne,sans-serif;">New Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Customer *</label>
                            <select class="form-select" name="customer_id" required>
                                <option value="">-- Select Customer --</option>
                                <?php foreach ($customers as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Product Name *</label>
                            <input type="text" class="form-control" name="product_name" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Quantity *</label>
                            <input type="number" class="form-control" name="quantity" min="1" value="1" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Unit Price (₱) *</label>
                            <input type="number" class="form-control" name="unit_price" min="0.01" step="0.01" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select" name="status">
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea class="form-control" name="notes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-accent">Create Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT ORDER MODAL -->
<div class="modal fade" id="editOrderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <form method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" style="font-family:Syne,sans-serif;">Edit Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Customer *</label>
                            <select class="form-select" name="customer_id" id="editCustomer" required>
                                <?php foreach ($customers as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Product Name *</label>
                            <input type="text" class="form-control" name="product_name" id="editProduct" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Quantity *</label>
                            <input type="number" class="form-control" name="quantity" id="editQty" min="1" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Unit Price (₱) *</label>
                            <input type="number" class="form-control" name="unit_price" id="editPrice" min="0.01" step="0.01" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select" name="status" id="editStatus">
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea class="form-control" name="notes" id="editNotes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-accent">Update Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DELETE FORM -->
<form method="POST" id="deleteForm" style="display:none;">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="deleteId">
</form>

<script>
function openEditModal(data) {
    document.getElementById('editId').value       = data.order_id;
    document.getElementById('editCustomer').value = data.customer_id;
    document.getElementById('editProduct').value  = data.product_name;
    document.getElementById('editQty').value      = data.quantity;
    document.getElementById('editPrice').value    = data.unit_price;
    document.getElementById('editStatus').value   = data.status;
    document.getElementById('editNotes').value    = data.notes ?? '';
    new bootstrap.Modal(document.getElementById('editOrderModal')).show();
}
function confirmDelete(id) {
    if (confirm('Delete this order? This action cannot be undone.')) {
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteForm').submit();
    }
}
</script>

<?php include '_footer.php'; ?>
