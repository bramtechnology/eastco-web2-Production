<?php
// =============================================
// Events Management (CRUD)
// =============================================

require_once 'includes/config.php';

requireLogin();

$pageTitle = 'Events';
$conn = getDBConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $event_title = sanitize($_POST['event_title']);
        $event_description = sanitize($_POST['event_description']);
        $event_date = $_POST['event_date'];
        $event_time = $_POST['event_time'] ?? null;
        $location = sanitize($_POST['location']);
        $event_type = sanitize($_POST['event_type']);
        
        $sql = "INSERT INTO events (event_title, event_description, event_date, event_time, location, event_type) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $event_title, $event_description, $event_date, $event_time, $location, $event_type);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Add Event', "Added: $event_title");
            header('Location: events.php?success=Event added successfully');
            exit();
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $event_title = sanitize($_POST['event_title']);
        $event_description = sanitize($_POST['event_description']);
        $event_date = $_POST['event_date'];
        $event_time = $_POST['event_time'] ?? null;
        $location = sanitize($_POST['location']);
        $event_type = sanitize($_POST['event_type']);
        
        $sql = "UPDATE events SET event_title=?, event_description=?, event_date=?, event_time=?, location=?, event_type=? 
                WHERE event_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $event_title, $event_description, $event_date, $event_time, $location, $event_type, $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Edit Event', "Edited: $event_title");
            header('Location: events.php?success=Event updated successfully');
            exit();
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $sql = "DELETE FROM events WHERE event_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Delete Event', "Deleted ID: $id");
            header('Location: events.php?success=Event deleted successfully');
            exit();
        }
    }
}

// Fetch events
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$countSql = "SELECT COUNT(*) as total FROM events";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'];
$pagination = getPaginationData($total, $page, $perPage);

$sql = "SELECT * FROM events ORDER BY event_date DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$events = $stmt->get_result();

include 'includes/header.php';
?>

<!-- Modal HTML (similar to announcements) -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Event</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="editId" value="">
                    
                    <div class="form-group">
                        <label for="event_title">Event Title *</label>
                        <input type="text" id="event_title" name="event_title" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_description">Description</label>
                        <textarea id="event_description" name="event_description" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="event_date">Date *</label>
                            <input type="date" id="event_date" name="event_date" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="event_time">Time</label>
                            <input type="time" id="event_time" name="event_time" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Location *</label>
                        <input type="text" id="location" name="location" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_type">Event Type</label>
                        <select id="event_type" name="event_type" class="form-control">
                            <option value="upcoming">Upcoming</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="past">Past</option>
                        </select>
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
                    <p>Are you sure you want to delete this event?</p>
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
        <h2>Manage Events</h2>
    </div>
    <div class="toolbar-right">
        <button class="btn btn-primary" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add Event
        </button>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Date</th>
                <th>Location</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($events->num_rows > 0): ?>
                <?php while ($row = $events->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['event_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['event_title']); ?></strong></td>
                        <td><?php echo formatDate($row['event_date'], 'M d, Y'); ?></td>
                        <td><?php echo htmlspecialchars($row['location']); ?></td>
                        <td><?php echo getStatusBadge($row['event_type']); ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="openDeleteModal(<?php echo $row['event_id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No events found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php echo generatePagination($pagination['page'], $pagination['totalPages'], ADMIN_URL . 'events.php?'); ?>

<script>
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Event';
    document.getElementById('formAction').value = 'add';
    document.getElementById('editId').value = '';
    document.getElementById('event_title').value = '';
    document.getElementById('event_description').value = '';
    document.getElementById('event_date').value = '';
    document.getElementById('event_time').value = '';
    document.getElementById('location').value = '';
    document.getElementById('event_type').value = 'upcoming';
    document.getElementById('eventModal').style.display = 'block';
}

function openEditModal(data) {
    document.getElementById('modalTitle').textContent = 'Edit Event';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('editId').value = data.event_id;
    document.getElementById('event_title').value = data.event_title;
    document.getElementById('event_description').value = data.event_description || '';
    document.getElementById('event_date').value = data.event_date;
    document.getElementById('event_time').value = data.event_time || '';
    document.getElementById('location').value = data.location;
    document.getElementById('event_type').value = data.event_type;
    document.getElementById('eventModal').style.display = 'block';
}

function openDeleteModal(id) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteModal').style.display = 'block';
}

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