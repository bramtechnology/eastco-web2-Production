<?php
// =============================================
// Admin Users Management (CRUD)
// =============================================

require_once 'includes/config.php';

requireLogin();

$pageTitle = 'Admin Users';
$conn = getDBConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add') {
        $username = isset($_POST['username']) ? sanitize($_POST['username']) : '';
        $full_name = isset($_POST['full_name']) ? sanitize($_POST['full_name']) : '';
        $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $role = isset($_POST['role']) ? sanitize($_POST['role']) : 'editor';
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Validate inputs
        if (empty($username) || empty($full_name) || empty($email)) {
            header('Location: users.php?error=Username, Full Name and Email are required');
            exit();
        }
        
        if (empty($password)) {
            header('Location: users.php?error=Password is required for new users');
            exit();
        }
        
        if (strlen($password) < 6) {
            header('Location: users.php?error=Password must be at least 6 characters');
            exit();
        }
        
        // Check if username or email already exists
        $checkSql = "SELECT * FROM admin_users WHERE username = ? OR email = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ss", $username, $email);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            header('Location: users.php?error=Username or Email already exists');
            exit();
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user
        $sql = "INSERT INTO admin_users (username, email, password, full_name, role, is_active) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $username, $email, $hashedPassword, $full_name, $role, $is_active);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Add Admin User', "Added: $username");
            header('Location: users.php?success=User added successfully');
            exit();
        } else {
            header('Location: users.php?error=' . urlencode($conn->error));
            exit();
        }
    } elseif ($action === 'edit') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $username = isset($_POST['username']) ? sanitize($_POST['username']) : '';
        $full_name = isset($_POST['full_name']) ? sanitize($_POST['full_name']) : '';
        $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $role = isset($_POST['role']) ? sanitize($_POST['role']) : 'editor';
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        if (empty($username) || empty($full_name) || empty($email)) {
            header('Location: users.php?error=Username, Full Name and Email are required');
            exit();
        }
        
        // Check if username or email exists for other users
        $checkSql = "SELECT * FROM admin_users WHERE (username = ? OR email = ?) AND admin_id != ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ssi", $username, $email, $id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            header('Location: users.php?error=Username or Email already exists');
            exit();
        }
        
        // Update query
        if (!empty($password)) {
            // Update with new password
            if (strlen($password) < 6) {
                header('Location: users.php?error=Password must be at least 6 characters');
                exit();
            }
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE admin_users SET username=?, email=?, password=?, full_name=?, role=?, is_active=? 
                    WHERE admin_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssii", $username, $email, $hashedPassword, $full_name, $role, $is_active, $id);
        } else {
            // Update without changing password
            $sql = "UPDATE admin_users SET username=?, email=?, full_name=?, role=?, is_active=? 
                    WHERE admin_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssii", $username, $email, $full_name, $role, $is_active, $id);
        }
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Edit Admin User', "Edited: $username");
            header('Location: users.php?success=User updated successfully');
            exit();
        } else {
            header('Location: users.php?error=' . urlencode($conn->error));
            exit();
        }
    } elseif ($action === 'delete') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        // Prevent deleting yourself
        if ($id == $_SESSION['admin_id']) {
            header('Location: users.php?error=You cannot delete yourself');
            exit();
        }
        
        $sql = "DELETE FROM admin_users WHERE admin_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Delete Admin User', "Deleted ID: $id");
            header('Location: users.php?success=User deleted successfully');
            exit();
        } else {
            header('Location: users.php?error=' . urlencode($conn->error));
            exit();
        }
    } elseif ($action === 'toggle_status') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $current_status = isset($_POST['current_status']) ? intval($_POST['current_status']) : 0;
        $new_status = $current_status ? 0 : 1;
        
        // Prevent deactivating yourself
        if ($id == $_SESSION['admin_id'] && $new_status == 0) {
            header('Location: users.php?error=You cannot deactivate yourself');
            exit();
        }
        
        $sql = "UPDATE admin_users SET is_active = ? WHERE admin_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $new_status, $id);
        
        if ($stmt->execute()) {
            $status_text = $new_status ? 'activated' : 'deactivated';
            logActivity($_SESSION['admin_id'], 'Toggle User Status', "User $status_text (ID: $id)");
            header('Location: users.php?success=User ' . $status_text . ' successfully');
            exit();
        } else {
            header('Location: users.php?error=' . urlencode($conn->error));
            exit();
        }
    }
}

// Fetch admin users
$sql = "SELECT * FROM admin_users ORDER BY created_at DESC";
$users = $conn->query($sql);

include 'includes/header.php';
?>

<!-- =============================================
ADD/EDIT MODAL
============================================= -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add User</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="editId" value="">
                    
                    <div class="form-group">
                        <label for="username">Username <span class="required">*</span></label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Enter username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="full_name">Full Name <span class="required">*</span></label>
                        <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Enter full name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password <span class="required" id="passwordRequired">*</span></label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter password (min 6 characters)">
                        <small class="form-text text-muted">Minimum 6 characters. Leave blank to keep current password when editing.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" class="form-control">
                            <option value="editor">Editor</option>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox">
                            <input type="checkbox" id="is_active" name="is_active" value="1" checked>
                            <label for="is_active">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =============================================
DELETE MODAL
============================================= -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteId" value="">
                    <p><i class="fas fa-exclamation-triangle" style="color: #ef4444; font-size: 1.5rem;"></i></p>
                    <p>Are you sure you want to delete this user? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =============================================
CONTENT
============================================= -->
<div class="table-toolbar">
    <div class="toolbar-left">
        <h2>Admin Users</h2>
        <span class="text-muted">Total: <?php echo $users ? $users->num_rows : 0; ?> users</span>
    </div>
    <div class="toolbar-right">
        <button class="btn btn-primary" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add User
        </button>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Last Login</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($users && $users->num_rows > 0): ?>
                <?php while ($row = $users->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['admin_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo getStatusBadge($row['role']); ?></td>
                        <td>
                            <?php if ($row['is_active']): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row['last_login'] ? formatDate($row['last_login']) : 'Never'; ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-<?php echo $row['is_active'] ? 'warning' : 'success'; ?>" 
                                    onclick="toggleStatus(<?php echo $row['admin_id']; ?>, <?php echo $row['is_active']; ?>)">
                                <i class="fas fa-<?php echo $row['is_active'] ? 'pause' : 'play'; ?>"></i>
                            </button>
                            <?php if ($row['admin_id'] != $_SESSION['admin_id']): ?>
                                <button class="btn btn-sm btn-danger" onclick="openDeleteModal(<?php echo $row['admin_id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            <?php else: ?>
                                <button class="btn btn-sm btn-secondary" disabled title="Cannot delete yourself">
                                    <i class="fas fa-lock"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">
                        <div style="padding: 40px;">
                            <i class="fas fa-user-shield" style="font-size: 3rem; color: #ddd;"></i>
                            <h3 style="margin-top: 10px;">No admin users found</h3>
                            <p style="color: #999;">Add a new admin user to manage the system.</p>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- =============================================
STYLES
============================================= -->
<style>
.required {
    color: #ef4444;
}

.text-muted {
    color: #999;
    font-size: 0.85rem;
    margin-left: 10px;
}

.form-text {
    font-size: 0.85rem;
    color: #6b7280;
    margin-top: 4px;
}
</style>

<!-- =============================================
JAVASCRIPT
============================================= -->
<script>
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add User';
    document.getElementById('formAction').value = 'add';
    document.getElementById('editId').value = '';
    document.getElementById('username').value = '';
    document.getElementById('full_name').value = '';
    document.getElementById('email').value = '';
    document.getElementById('password').value = '';
    document.getElementById('password').required = true;
    document.getElementById('passwordRequired').style.display = 'inline';
    document.getElementById('role').value = 'editor';
    document.getElementById('is_active').checked = true;
    document.getElementById('userModal').style.display = 'block';
}

function openEditModal(data) {
    document.getElementById('modalTitle').textContent = 'Edit User';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('editId').value = data.admin_id;
    document.getElementById('username').value = data.username;
    document.getElementById('full_name').value = data.full_name;
    document.getElementById('email').value = data.email;
    document.getElementById('password').value = '';
    document.getElementById('password').required = false;
    document.getElementById('passwordRequired').style.display = 'none';
    document.getElementById('role').value = data.role;
    document.getElementById('is_active').checked = data.is_active == 1;
    document.getElementById('userModal').style.display = 'block';
}

function openDeleteModal(id) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteModal').style.display = 'block';
}

function toggleStatus(id, currentStatus) {
    const action = currentStatus ? 'deactivate' : 'activate';
    if (!confirm('Are you sure you want to ' + action + ' this user?')) return;
    
    const formData = new FormData();
    formData.append('action', 'toggle_status');
    formData.append('id', id);
    formData.append('current_status', currentStatus);
    
    fetch('users.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(() => {
        location.reload();
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

// Close modals
document.querySelectorAll('.modal').forEach(function(modal) {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });
});

document.querySelectorAll('.close').forEach(function(btn) {
    btn.addEventListener('click', function() {
        this.closest('.modal').style.display = 'none';
    });
});

// Keyboard shortcut - Escape to close modals
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal').forEach(function(modal) {
            if (modal.style.display === 'block') {
                modal.style.display = 'none';
            }
        });
    }
});

// Form validation
document.querySelector('#userModal form').addEventListener('submit', function(e) {
    const action = document.getElementById('formAction').value;
    const password = document.getElementById('password');
    
    if (action === 'add' && (!password.value || password.value.length < 6)) {
        e.preventDefault();
        alert('Password is required and must be at least 6 characters.');
        password.focus();
        return false;
    }
    
    if (action === 'edit' && password.value && password.value.length < 6) {
        e.preventDefault();
        alert('Password must be at least 6 characters.');
        password.focus();
        return false;
    }
});
</script>

<?php include 'includes/footer.php'; ?>
