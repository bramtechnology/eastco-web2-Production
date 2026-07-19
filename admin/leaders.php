<?php
// =============================================
// Leaders Management (CRUD) - Using uploadFile()
// =============================================

require_once 'includes/config.php';

requireLogin();

$pageTitle = 'Leaders';
$conn = getDBConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = $action === 'edit' ? intval($_POST['id']) : 0;
        $full_name = sanitize($_POST['full_name']);
        $position = sanitize($_POST['position']);
        $bio = sanitize($_POST['bio']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $order_priority = intval($_POST['order_priority']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Handle image upload using uploadFile()
        $profile_image = $_POST['current_image'] ?? '';
        
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = getUploadDir('leaders');
            
            $result = uploadFile($_FILES['profile_image'], $uploadDir);
            if ($result['success']) {
                // Delete old image if exists
                if (!empty($profile_image) && file_exists($profile_image)) {
                    deleteFile($profile_image);
                }
                $profile_image = 'assets/images/leaders/' . $result['filename'];
            } else {
                header('Location: leaders.php?error=' . urlencode($result['error']));
                exit();
            }
        }
        
        if ($action === 'add') {
            $sql = "INSERT INTO leaders (full_name, position, bio, email, phone, profile_image, order_priority, is_active) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssii", $full_name, $position, $bio, $email, $phone, $profile_image, $order_priority, $is_active);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'Add Leader', "Added: $full_name");
                header('Location: leaders.php?success=Leader added successfully');
                exit();
            } else {
                header('Location: leaders.php?error=' . urlencode($conn->error));
                exit();
            }
        } else {
            $sql = "UPDATE leaders SET full_name=?, position=?, bio=?, email=?, phone=?, profile_image=?, order_priority=?, is_active=? 
                    WHERE leader_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssiii", $full_name, $position, $bio, $email, $phone, $profile_image, $order_priority, $is_active, $id);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'Edit Leader', "Edited: $full_name");
                header('Location: leaders.php?success=Leader updated successfully');
                exit();
            } else {
                header('Location: leaders.php?error=' . urlencode($conn->error));
                exit();
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        
        // Get image path to delete
        $imgSql = "SELECT profile_image FROM leaders WHERE leader_id = ?";
        $imgStmt = $conn->prepare($imgSql);
        $imgStmt->bind_param("i", $id);
        $imgStmt->execute();
        $imgResult = $imgStmt->get_result();
        if ($imgRow = $imgResult->fetch_assoc()) {
            if (!empty($imgRow['profile_image']) && file_exists($imgRow['profile_image'])) {
                deleteFile($imgRow['profile_image']);
            }
        }
        
        $sql = "DELETE FROM leaders WHERE leader_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Delete Leader', "Deleted ID: $id");
            header('Location: leaders.php?success=Leader deleted successfully');
            exit();
        } else {
            header('Location: leaders.php?error=' . urlencode($conn->error));
            exit();
        }
    }
}

// Fetch leaders
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$countSql = "SELECT COUNT(*) as total FROM leaders";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'] ?? 0;
$pagination = getPaginationData($total, $page, $perPage);

$sql = "SELECT * FROM leaders ORDER BY order_priority ASC, leader_id ASC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$leaders = $stmt->get_result();

include 'includes/header.php';
?>

<!-- Modal HTML -->
<div class="modal fade" id="leaderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Leader</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="editId" value="">
                    <input type="hidden" name="current_image" id="currentImage" value="">
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="position">Position *</label>
                            <input type="text" id="position" name="position" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="bio">Bio</label>
                        <textarea id="bio" name="bio" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="profile_image">Profile Image</label>
                        <input type="file" id="profile_image" name="profile_image" class="form-control-file" accept="image/*">
                        <small class="form-text text-muted">Max size: 5MB. Supported: JPG, PNG, GIF, WebP</small>
                        <div id="imagePreview" class="mt-2"></div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="order_priority">Display Order</label>
                            <input type="number" id="order_priority" name="order_priority" class="form-control" value="0">
                        </div>
                        <div class="form-group col-md-6">
                            <div class="checkbox" style="margin-top: 32px;">
                                <input type="checkbox" id="is_active" name="is_active" value="1" checked>
                                <label for="is_active">Active</label>
                            </div>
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

<!-- Delete Modal -->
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
                    <p>Are you sure you want to delete this leader?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Content -->
<div class="table-toolbar">
    <div class="toolbar-left">
        <h2>Manage Leaders</h2>
    </div>
    <div class="toolbar-right">
        <button class="btn btn-primary" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add Leader
        </button>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Position</th>
                <th>Order</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($leaders->num_rows > 0): ?>
                <?php while ($row = $leaders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['leader_id']; ?></td>
                        <td>
                            <?php if ($row['profile_image']): ?>
                                <img src="<?php echo '../' . $row['profile_image']; ?>" alt="Leader" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                            <?php else: ?>
                                <div style="width: 50px; height: 50px; background: #ddd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['position']); ?></td>
                        <td><?php echo $row['order_priority']; ?></td>
                        <td><?php echo $row['is_active'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>'; ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="openDeleteModal(<?php echo $row['leader_id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">No leaders found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php echo generatePagination($pagination['page'], $pagination['totalPages'], 'leaders.php?'); ?>

<script>
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Leader';
    document.getElementById('formAction').value = 'add';
    document.getElementById('editId').value = '';
    document.getElementById('currentImage').value = '';
    document.getElementById('full_name').value = '';
    document.getElementById('position').value = '';
    document.getElementById('bio').value = '';
    document.getElementById('email').value = '';
    document.getElementById('phone').value = '';
    document.getElementById('order_priority').value = '0';
    document.getElementById('is_active').checked = true;
    document.getElementById('imagePreview').innerHTML = '';
    document.getElementById('leaderModal').style.display = 'block';
}

function openEditModal(data) {
    document.getElementById('modalTitle').textContent = 'Edit Leader';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('editId').value = data.leader_id;
    document.getElementById('currentImage').value = data.profile_image || '';
    document.getElementById('full_name').value = data.full_name;
    document.getElementById('position').value = data.position;
    document.getElementById('bio').value = data.bio || '';
    document.getElementById('email').value = data.email || '';
    document.getElementById('phone').value = data.phone || '';
    document.getElementById('order_priority').value = data.order_priority || 0;
    document.getElementById('is_active').checked = data.is_active == 1;
    
    if (data.profile_image) {
        document.getElementById('imagePreview').innerHTML = `<img src="../${data.profile_image}" style="max-width: 100px; max-height: 100px; border-radius: 8px;">`;
    }
    document.getElementById('leaderModal').style.display = 'block';
}

function openDeleteModal(id) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteModal').style.display = 'block';
}

// Image preview
document.getElementById('profile_image').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" style="max-width: 100px; max-height: 100px; border-radius: 8px;">`;
        };
        reader.readAsDataURL(this.files[0]);
    }
});

// Close modals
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
</script>

<?php include 'includes/footer.php'; ?>