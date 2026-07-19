<?php
// =============================================
// Services Management (CRUD)
// =============================================

require_once 'includes/config.php';

requireLogin();

$pageTitle = 'Services';
$conn = getDBConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = $action === 'edit' ? intval($_POST['id']) : 0;
        $service_name = isset($_POST['service_name']) ? sanitize($_POST['service_name']) : '';
        $service_description = isset($_POST['service_description']) ? sanitize($_POST['service_description']) : '';
        $icon_class = isset($_POST['icon_class']) ? sanitize($_POST['icon_class']) : 'fa-star';
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        if (empty($service_name) || empty($service_description)) {
            header('Location: services.php?error=Service name and description are required');
            exit();
        }
        
        if ($action === 'add') {
            $sql = "INSERT INTO services (service_name, service_description, icon_class, is_active) 
                    VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $service_name, $service_description, $icon_class, $is_active);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'Add Service', "Added: $service_name");
                header('Location: services.php?success=Service added successfully');
                exit();
            } else {
                header('Location: services.php?error=' . urlencode($conn->error));
                exit();
            }
        } else {
            $sql = "UPDATE services SET service_name=?, service_description=?, icon_class=?, is_active=? 
                    WHERE service_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssii", $service_name, $service_description, $icon_class, $is_active, $id);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'Edit Service', "Edited: $service_name");
                header('Location: services.php?success=Service updated successfully');
                exit();
            } else {
                header('Location: services.php?error=' . urlencode($conn->error));
                exit();
            }
        }
    } elseif ($action === 'delete') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        if ($id > 0) {
            $sql = "DELETE FROM services WHERE service_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'Delete Service', "Deleted ID: $id");
                header('Location: services.php?success=Service deleted successfully');
                exit();
            } else {
                header('Location: services.php?error=' . urlencode($conn->error));
                exit();
            }
        }
    } elseif ($action === 'toggle_status') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $current_status = isset($_POST['current_status']) ? intval($_POST['current_status']) : 0;
        $new_status = $current_status ? 0 : 1;
        
        $sql = "UPDATE services SET is_active = ? WHERE service_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $new_status, $id);
        
        if ($stmt->execute()) {
            $status_text = $new_status ? 'activated' : 'deactivated';
            logActivity($_SESSION['admin_id'], 'Toggle Service', "Service $status_text (ID: $id)");
            header('Location: services.php?success=Service ' . $status_text . ' successfully');
            exit();
        } else {
            header('Location: services.php?error=' . urlencode($conn->error));
            exit();
        }
    }
}

// Fetch services
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$countSql = "SELECT COUNT(*) as total FROM services";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'] ?? 0;
$pagination = getPaginationData($total, $page, $perPage);

$sql = "SELECT * FROM services ORDER BY service_id ASC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$services = $stmt->get_result();

include 'includes/header.php';
?>

<!-- =============================================
ADD/EDIT MODAL
============================================= -->
<div class="modal fade" id="serviceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Service</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="editId" value="">
                    
                    <div class="form-group">
                        <label for="service_name">Service Name <span class="required">*</span></label>
                        <input type="text" id="service_name" name="service_name" class="form-control" 
                               placeholder="e.g., Academic Advising" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="service_description">Description <span class="required">*</span></label>
                        <textarea id="service_description" name="service_description" class="form-control" 
                                  rows="3" placeholder="Describe the service" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="icon_class">Icon Class</label>
                        <div class="icon-selector">
                            <input type="text" id="icon_class" name="icon_class" class="form-control" 
                                   placeholder="fa-graduation-cap" value="fa-star">
                            <small class="form-text">Font Awesome icon class. <a href="https://fontawesome.com/icons" target="_blank">Browse icons</a></small>
                        </div>
                        <div style="margin-top: 10px;">
                            <label>Preview:</label>
                            <span id="iconPreview" style="font-size: 2rem; color: var(--gold);"><i class="fas fa-star"></i></span>
                        </div>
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
                    <button type="submit" class="btn btn-primary">Save</button>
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
                    <p>Are you sure you want to delete this service? This action cannot be undone.</p>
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
        <h2>Manage Services</h2>
        <span class="text-muted">Total: <?php echo $total; ?> services</span>
    </div>
    <div class="toolbar-right">
        <button class="btn btn-primary" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add Service
        </button>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Icon</th>
                <th>Service Name</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($services && $services->num_rows > 0): ?>
                <?php while ($row = $services->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['service_id']; ?></td>
                        <td style="font-size: 1.5rem; color: var(--gold);">
                            <i class="fas <?php echo htmlspecialchars($row['icon_class'] ?? 'fa-star'); ?>"></i>
                        </td>
                        <td><strong><?php echo htmlspecialchars($row['service_name']); ?></strong></td>
                        <td><?php echo truncateText($row['service_description'], 60); ?></td>
                        <td>
                            <?php if ($row['is_active']): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-<?php echo $row['is_active'] ? 'warning' : 'success'; ?>" 
                                    onclick="toggleStatus(<?php echo $row['service_id']; ?>, <?php echo $row['is_active']; ?>)">
                                <i class="fas fa-<?php echo $row['is_active'] ? 'pause' : 'play'; ?>"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="openDeleteModal(<?php echo $row['service_id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">
                        <div style="padding: 40px;">
                            <i class="fas fa-concierge-bell" style="font-size: 3rem; color: #ddd;"></i>
                            <h3 style="margin-top: 10px;">No services found</h3>
                            <p style="color: #999;">Click "Add Service" to create your first service.</p>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php echo generatePagination($pagination['page'], $pagination['totalPages'], 'services.php?'); ?>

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

.form-text a {
    color: var(--gold);
    text-decoration: none;
}

.form-text a:hover {
    text-decoration: underline;
}

#iconPreview {
    display: inline-block;
    padding: 8px 15px;
    background: var(--light-gray);
    border-radius: var(--border-radius);
    min-width: 60px;
    text-align: center;
}

/* Icon selector suggestions */
.icon-suggestions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 8px;
}

.icon-suggestion {
    padding: 8px 12px;
    border: 2px solid var(--gray-200);
    border-radius: var(--border-radius);
    cursor: pointer;
    transition: var(--transition);
    font-size: 1.1rem;
    background: var(--white);
}

.icon-suggestion:hover {
    border-color: var(--gold);
    background: var(--gold-light);
}

.icon-suggestion.selected {
    border-color: var(--gold);
    background: var(--gold);
    color: var(--white);
}
</style>

<!-- =============================================
JAVASCRIPT
============================================= -->
<script>
// =============================================
// Icon Preview
// =============================================
document.getElementById('icon_class').addEventListener('input', function() {
    const icon = this.value.trim() || 'fa-star';
    document.getElementById('iconPreview').innerHTML = `<i class="fas ${icon}"></i>`;
});

// Common icon suggestions
const commonIcons = [
    'fa-star', 'fa-graduation-cap', 'fa-briefcase', 'fa-heart', 
    'fa-book', 'fa-laptop', 'fa-users', 'fa-chart-line',
    'fa-handshake', 'fa-lightbulb', 'fa-rocket', 'fa-shield-alt',
    'fa-globe', 'fa-university', 'fa-cog', 'fa-tools'
];

// Add icon suggestions
const iconSuggestionsDiv = document.createElement('div');
iconSuggestionsDiv.className = 'icon-suggestions';
commonIcons.forEach(icon => {
    const span = document.createElement('span');
    span.className = 'icon-suggestion';
    span.innerHTML = `<i class="fas ${icon}"></i> ${icon}`;
    span.onclick = function() {
        document.getElementById('icon_class').value = icon;
        document.getElementById('iconPreview').innerHTML = `<i class="fas ${icon}"></i>`;
        document.querySelectorAll('.icon-suggestion').forEach(el => el.classList.remove('selected'));
        this.classList.add('selected');
    };
    iconSuggestionsDiv.appendChild(span);
});

document.querySelector('#icon_class').parentNode.appendChild(iconSuggestionsDiv);

// =============================================
// Modal Functions
// =============================================
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Service';
    document.getElementById('formAction').value = 'add';
    document.getElementById('editId').value = '';
    document.getElementById('service_name').value = '';
    document.getElementById('service_description').value = '';
    document.getElementById('icon_class').value = 'fa-star';
    document.getElementById('is_active').checked = true;
    document.getElementById('iconPreview').innerHTML = '<i class="fas fa-star"></i>';
    document.querySelectorAll('.icon-suggestion').forEach(el => el.classList.remove('selected'));
    document.getElementById('serviceModal').style.display = 'block';
}

function openEditModal(data) {
    document.getElementById('modalTitle').textContent = 'Edit Service';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('editId').value = data.service_id;
    document.getElementById('service_name').value = data.service_name;
    document.getElementById('service_description').value = data.service_description;
    document.getElementById('icon_class').value = data.icon_class || 'fa-star';
    document.getElementById('is_active').checked = data.is_active == 1;
    document.getElementById('iconPreview').innerHTML = `<i class="fas ${data.icon_class || 'fa-star'}"></i>`;
    document.querySelectorAll('.icon-suggestion').forEach(el => el.classList.remove('selected'));
    document.getElementById('serviceModal').style.display = 'block';
}

function openDeleteModal(id) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteModal').style.display = 'block';
}

function toggleStatus(id, currentStatus) {
    const action = currentStatus ? 'deactivate' : 'activate';
    if (!confirm(`Are you sure you want to ${action} this service?`)) return;
    
    const formData = new FormData();
    formData.append('action', 'toggle_status');
    formData.append('id', id);
    formData.append('current_status', currentStatus);
    
    fetch('services.php', {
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

// =============================================
// Close Modals
// =============================================
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) this.style.display = 'none';
    });
});

document.querySelectorAll('.close').forEach(btn => {
    btn.addEventListener('click', function() {
        this.closest('.modal').style.display = 'none';
    });
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal').forEach(modal => {
            if (modal.style.display === 'block') {
                modal.style.display = 'none';
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>