<?php
/**
 * users.php - Admin-only user management (CRUD).
 * ITEL 203 - Smart Order Management System
 */

require_once '../classes/Auth.php';
require_once '../classes/User.php';

$auth = new Auth();
$auth->requireAdmin(); // Only admins

$model   = new User();
$message = '';
$msgType = 'success';
$currentUserId = $auth->getCurrentUserId();

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    if (!empty($_POST['username']) && !empty($_POST['password']) && !empty($_POST['full_name'])) {
        if ($model->create($_POST['username'], $_POST['password'], $_POST['full_name'], $_POST['role'] ?? 'staff')) {
            $message = 'User created successfully!';
        } else {
            $message = 'Error: Username may already exist.'; $msgType = 'danger';
        }
    } else {
        $message = 'All fields are required.'; $msgType = 'danger';
    }
}

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id && !empty($_POST['full_name']) && !empty($_POST['username'])) {
        if ($model->update($id, $_POST['username'], $_POST['full_name'], $_POST['role'] ?? 'staff', $_POST['new_password'] ?? '')) {
            $message = 'User updated successfully!';
        } else {
            $message = 'Error updating user. Username may already be taken.'; $msgType = 'danger';
        }
    } else {
        $message = 'Username and Full Name are required.'; $msgType = 'danger';
    }
}

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id === $currentUserId) {
        $message = 'You cannot delete your own account.'; $msgType = 'warning';
    } elseif ($id && $model->delete($id)) {
        $message = 'User deleted.';
    } else {
        $message = 'Error deleting user.'; $msgType = 'danger';
    }
}

$users     = $model->getAllUsers();
$pageTitle = 'Manage Users – Smart OMS';
include '_navbar.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-shield-person me-2" style="color:#C4874A;"></i>Manage Users</h1>
        <p>Admin-only: add, edit, or remove staff accounts.</p>
    </div>
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-plus-lg me-1"></i>Add User
    </button>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?= $msgType ?> alert-dismissible fade show">
        <?= htmlspecialchars($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><i class="bi bi-people me-2" style="color:#C4874A;"></i>Staff Accounts</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th><th>Created</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php $rowNum = 0; foreach ($users as $u): $rowNum++; ?>
                    <tr>
                        <td><strong>#<?= $rowNum ?></strong></td>
                        <td><?= htmlspecialchars($u['username']) ?>
                            <?php if ($u['id'] == $currentUserId): ?>
                                <span class="badge bg-success ms-1">You</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($u['full_name']) ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                                <?= ucfirst($u['role']) ?>
                            </span>
                        </td>
                        <td class="text-muted"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1"
                                onclick="openEditModal(<?= htmlspecialchars(json_encode($u)) ?>)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <?php if ($u['id'] != $currentUserId): ?>
                            <button class="btn btn-sm btn-outline-danger"
                                onclick="confirmDelete(<?= $u['id'] ?>, '<?= htmlspecialchars($u['full_name']) ?>')">
                                <i class="bi bi-trash"></i>
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ADD USER MODAL -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <form method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" style="font-family:Syne,sans-serif;">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username *</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name *</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password *</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <select class="form-select" name="role">
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-accent">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT USER MODAL -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <form method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" style="font-family:Syne,sans-serif;">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username *</label>
                        <input type="text" class="form-control" name="username" id="editUsername" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name *</label>
                        <input type="text" class="form-control" name="full_name" id="editFullName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <select class="form-select" name="role" id="editRole">
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Password <small class="text-muted">(leave blank to keep current)</small></label>
                        <input type="password" class="form-control" name="new_password">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-accent">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form method="POST" id="deleteForm" style="display:none;">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="deleteId">
</form>

<script>
function openEditModal(data) {
    document.getElementById('editId').value       = data.id;
    document.getElementById('editUsername').value = data.username;
    document.getElementById('editFullName').value = data.full_name;
    document.getElementById('editRole').value     = data.role;
    new bootstrap.Modal(document.getElementById('editUserModal')).show();
}
function confirmDelete(id, name) {
    if (confirm(`Delete user "${name}"?`)) {
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteForm').submit();
    }
}
</script>

<?php include '_footer.php'; ?>
