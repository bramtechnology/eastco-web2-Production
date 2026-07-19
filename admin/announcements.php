<?php
// =============================================
// Announcements Management (CRUD) - FULLY FIXED
// =============================================

require_once 'includes/config.php';

requireLogin();

$pageTitle = 'Announcements';
$conn = getDBConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add') {
        $title = isset($_POST['title']) ? sanitize($_POST['title']) : '';
        $content = isset($_POST['content']) ? sanitize($_POST['content']) : '';
        $priority = isset($_POST['priority']) ? sanitize($_POST['priority']) : 'medium';
        $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        if (empty($title) || empty($content)) {
            header('Location: announcements.php?error=Title and content are required');
            exit();
        }
        
        // FIXED: Remove created_by from INSERT
        $sql = "INSERT INTO announcements (title, content, priority, is_active, expiry_date) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssis", $title, $content, $priority, $is_active, $expiry_date);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Add Announcement', "Added: $title");
            header('Location: announcements.php?success=Announcement added successfully');
            exit();
        } else {
            header('Location: announcements.php?error=' . urlencode($conn->error));
            exit();
        }
    } elseif ($action === 'edit') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $title = isset($_POST['title']) ? sanitize($_POST['title']) : '';
        $content = isset($_POST['content']) ? sanitize($_POST['content']) : '';
        $priority = isset($_POST['priority']) ? sanitize($_POST['priority']) : 'medium';
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
        
        $sql = "UPDATE announcements SET title=?, content=?, priority=?, is_active=?, expiry_date=? 
                WHERE announcement_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssisi", $title, $content, $priority, $is_active, $expiry_date, $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Edit Announcement', "Edited: $title");
            header('Location: announcements.php?success=Announcement updated successfully');
            exit();
        } else {
            header('Location: announcements.php?error=' . urlencode($conn->error));
            exit();
        }
    } elseif ($action === 'delete') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        $sql = "DELETE FROM announcements WHERE announcement_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Delete Announcement', "Deleted ID: $id");
            header('Location: announcements.php?success=Announcement deleted successfully');
            exit();
        } else {
            header('Location: announcements.php?error=' . urlencode($conn->error));
            exit();
        }
    }
}

// Fetch announcements
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$countSql = "SELECT COUNT(*) as total FROM announcements";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'] ?? 0;
$pagination = getPaginationData($total, $page, $perPage);

$sql = "SELECT * FROM announcements ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$announcements = $stmt->get_result();

include 'includes/header.php';
?>

<!-- =============================================
ADD/EDIT MODAL
============================================= -->
<div class="modal fade" id="announcementModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Announcement</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="editId" value="">
                    
                    <div class="form-group">
                        <label for="title">Title <span class="required">*</span></label>
                        <input type="text" id="title" name="title" class="form-control" placeholder="Enter announcement title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Content <span class="required">*</span></label>
                        <textarea id="content" name="content" class="form-control" rows="5" placeholder="Enter announcement details" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="priority">Priority</label>
                        <select id="priority" name="priority" class="form-control">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date</label>
                        <input type="date" id="expiry_date" name="expiry_date" class="form-control">
                        <small class="form-text text-muted">Leave empty if no expiry date</small>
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
                    <p>Are you sure you want to delete this announcement? This action cannot be undone.</p>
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
        <h2>Manage Announcements</h2>
        <span class="text-muted">Total: <?php echo $total; ?> announcements</span>
    </div>
    <div class="toolbar-right">
        <button class="btn btn-primary" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add Announcement
        </button>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Expiry</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($announcements && $announcements->num_rows > 0): ?>
                <?php while ($row = $announcements->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['announcement_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                        <td><?php echo truncateText($row['content'], 60); ?></td>
                        <td><?php echo getStatusBadge($row['priority']); ?></td>
                        <td>
                            <?php if ($row['is_active']): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['expiry_date']): ?>
                                <?php echo date('M d, Y', strtotime($row['expiry_date'])); ?>
                            <?php else: ?>
                                <span class="text-muted">Never</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo formatDate($row['created_at']); ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="openDeleteModal(<?php echo $row['announcement_id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">
                        <div style="padding: 40px;">
                            <i class="fas fa-bullhorn" style="font-size: 3rem; color: #ddd;"></i>
                            <h3 style="margin-top: 10px;">No announcements found</h3>
                            <p style="color: #999;">Click "Add Announcement" to create your first announcement.</p>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php echo generatePagination($pagination['page'], $pagination['totalPages'], 'announcements.php?'); ?>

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
    document.getElementById('modalTitle').textContent = 'Add Announcement';
    document.getElementById('formAction').value = 'add';
    document.getElementById('editId').value = '';
    document.getElementById('title').value = '';
    document.getElementById('content').value = '';
    document.getElementById('priority').value = 'medium';
    document.getElementById('expiry_date').value = '';
    document.getElementById('is_active').checked = true;
    document.getElementById('announcementModal').style.display = 'block';
}

function openEditModal(data) {
    document.getElementById('modalTitle').textContent = 'Edit Announcement';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('editId').value = data.announcement_id;
    document.getElementById('title').value = data.title;
    document.getElementById('content').value = data.content;
    document.getElementById('priority').value = data.priority;
    document.getElementById('expiry_date').value = data.expiry_date || '';
    document.getElementById('is_active').checked = data.is_active == 1;
    document.getElementById('announcementModal').style.display = 'block';
}

function openDeleteModal(id) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteModal').style.display = 'block';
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
</script>

<?php include 'includes/footer.php'; ?>
