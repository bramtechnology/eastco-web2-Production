<?php
// =============================================
// Registrations Management (CRUD)
// =============================================

require_once 'includes/config.php';

requireLogin();

$pageTitle = 'Registrations';
$conn = getDBConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'update_status') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $status = isset($_POST['status']) ? sanitize($_POST['status']) : '';
        
        $allowedStatus = ['pending', 'confirmed', 'cancelled'];
        if (!in_array($status, $allowedStatus)) {
            header('Location: registrations.php?error=Invalid status');
            exit();
        }
        
        $sql = "UPDATE event_registrations SET status = ? WHERE registration_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Update Registration Status', "ID: $id, Status: $status");
            header('Location: registrations.php?success=Registration status updated successfully');
            exit();
        } else {
            header('Location: registrations.php?error=' . urlencode($conn->error));
            exit();
        }
    } elseif ($action === 'delete') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        $sql = "DELETE FROM event_registrations WHERE registration_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Delete Registration', "Deleted ID: $id");
            header('Location: registrations.php?success=Registration deleted successfully');
            exit();
        } else {
            header('Location: registrations.php?error=' . urlencode($conn->error));
            exit();
        }
    }
}

// Fetch registrations
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$countSql = "SELECT COUNT(*) as total FROM event_registrations";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'] ?? 0;
$pagination = getPaginationData($total, $page, $perPage);

$sql = "SELECT r.*, e.event_title 
        FROM event_registrations r 
        LEFT JOIN events e ON r.event_id = e.event_id 
        ORDER BY r.registered_at DESC 
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$registrations = $stmt->get_result();

include 'includes/header.php';
?>

<!-- =============================================
UPDATE STATUS MODAL
============================================= -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Registration Status</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="id" id="statusId" value="">
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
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
                    <p>Are you sure you want to delete this registration? This action cannot be undone.</p>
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
        <h2>Event Registrations</h2>
        <span class="text-muted">Total: <?php echo $total; ?> registrations</span>
    </div>
    <div class="toolbar-right">
        <a href="events.php" class="btn btn-primary">
            <i class="fas fa-calendar-alt"></i> View Events
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Event</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Registration No</th>
                <th>Status</th>
                <th>Registered</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($registrations && $registrations->num_rows > 0): ?>
                <?php while ($row = $registrations->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['registration_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['event_title'] ?? 'N/A'); ?></td>
                        <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($row['registration_no'] ?? '-'); ?></td>
                        <td><?php echo getStatusBadge($row['status']); ?></td>
                        <td><?php echo formatDate($row['registered_at']); ?></td>
                        <td>
                            <button class="btn btn-sm btn-success" onclick="openStatusModal(<?php echo $row['registration_id']; ?>, '<?php echo $row['status']; ?>')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="openDeleteModal(<?php echo $row['registration_id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center">
                        <div style="padding: 40px;">
                            <i class="fas fa-user-plus" style="font-size: 3rem; color: #ddd;"></i>
                            <h3 style="margin-top: 10px;">No registrations found</h3>
                            <p style="color: #999;">Students will appear here when they register for events.</p>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php echo generatePagination($pagination['page'], $pagination['totalPages'], 'registrations.php?'); ?>

<!-- =============================================
STYLES
============================================= -->
<style>
.text-muted {
    color: #999;
    font-size: 0.85rem;
    margin-left: 10px;
}
</style>

<!-- =============================================
JAVASCRIPT
============================================= -->
<script>
function openStatusModal(id, currentStatus) {
    document.getElementById('statusId').value = id;
    document.getElementById('status').value = currentStatus;
    document.getElementById('statusModal').style.display = 'block';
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
