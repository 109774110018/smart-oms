<?php
/**
 * customers.php - Full CRUD for Customer entity.
 * ITEL 203 - Smart Order Management System
 */

require_once '../classes/Auth.php';
require_once '../classes/Customer.php';

$auth     = new Auth();
$auth->requireLogin();
$model    = new Customer();
$userId   = $auth->getCurrentUserId();
$message  = '';
$msgType  = 'success';

// ── CREATE ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $required = ['first_name','last_name','email'];
    $valid = true;
    foreach ($required as $f) {
        if (empty(trim($_POST[$f] ?? ''))) { $valid = false; break; }
    }
    if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) $valid = false;

    if ($valid) {
        if ($model->create($_POST, $userId)) {
            $message = 'Customer added successfully!';
        } else {
            $message = 'Error adding customer. Email may already exist.';
            $msgType = 'danger';
        }
    } else {
        $message = 'Please fill in all required fields with valid data.';
        $msgType = 'danger';
    }
}

// ── UPDATE ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id && !empty($_POST['first_name']) && !empty($_POST['last_name']) && filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        if ($model->update($id, $_POST)) {
            $message = 'Customer updated successfully!';
        } else {
            $message = 'Error updating customer.';
            $msgType = 'danger';
        }
    } else {
        $message = 'Invalid data. Please check all fields.';
        $msgType = 'danger';
    }
}

// ── DELETE ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id && $model->delete($id)) {
        $message = 'Customer deleted successfully.';
    } else {
        $message = 'Error deleting customer.';
        $msgType = 'danger';
    }
}

$customers = $model->getAllWithCreator();
$pageTitle = 'Customers – Smart OMS';
include '_navbar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-people me-2" style="color:#C4874A;"></i>Customers</h1>
        <p>Manage customer information and records.</p>
    </div>
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
        <i class="bi bi-plus-lg me-1"></i>Add Customer
    </button>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <i class="bi bi-table me-2" style="color:#C4874A;"></i>
        All Customers <span class="badge bg-secondary ms-1"><?= count($customers) ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th>
                        <th>Orders</th><th>Created By</th><th>Date Added</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">No customers found.</td></tr>
                    <?php else: ?>
                        <?php $rowNum = 0; foreach ($customers as $c): $rowNum++; ?>
                        <tr>
                            <td><strong>#<?= $rowNum ?></strong></td>
                            <td><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></td>
                            <td><?= htmlspecialchars($c['email']) ?></td>
                            <td><?= htmlspecialchars($c['phone'] ?: '—') ?></td>
                            <td><span class="badge bg-primary"><?= $c['order_count'] ?></span></td>
                            <td><?= htmlspecialchars($c['created_by_name']) ?></td>
                            <td class="text-muted"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1"
                                    onclick="openEditModal(<?= htmlspecialchars(json_encode($c)) ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete(<?= $c['id'] ?>, '<?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?>')">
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

<!-- ADD MODAL -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:14px; border:none;">
            <form method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" style="font-family:Syne,sans-serif;">Add New Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">First Name *</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Last Name *</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" class="form-control" name="phone">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea class="form-control" name="address" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-accent">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:14px; border:none;">
            <form method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" style="font-family:Syne,sans-serif;">Edit Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">First Name *</label>
                            <input type="text" class="form-control" name="first_name" id="editFirst" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Last Name *</label>
                            <input type="text" class="form-control" name="last_name" id="editLast" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email *</label>
                            <input type="email" class="form-control" name="email" id="editEmail" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" class="form-control" name="phone" id="editPhone">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea class="form-control" name="address" id="editAddress" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-accent">Update Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DELETE FORM (hidden) -->
<form method="POST" id="deleteForm" style="display:none;">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="deleteId">
</form>

<script>
function openEditModal(data) {
    document.getElementById('editId').value      = data.id;
    document.getElementById('editFirst').value   = data.first_name;
    document.getElementById('editLast').value    = data.last_name;
    document.getElementById('editEmail').value   = data.email;
    document.getElementById('editPhone').value   = data.phone ?? '';
    document.getElementById('editAddress').value = data.address ?? '';
    new bootstrap.Modal(document.getElementById('editCustomerModal')).show();
}
function confirmDelete(id, name) {
    if (confirm(`Delete customer "${name}"?\nThis will also delete their orders.`)) {
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteForm').submit();
    }
}
</script>

<?php include '_footer.php'; ?>
