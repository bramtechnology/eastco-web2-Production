<?php
// =============================================
// Contacts Management
// =============================================

require_once 'includes/config.php';  // ONLY THIS

requireLogin();

$pageTitle = 'Contacts';
$conn = getDBConnection();

$sql = "SELECT * FROM contacts ORDER BY created_at DESC";
$contacts = $conn->query($sql);

include 'includes/header.php';
?>

<div class="table-toolbar">
    <div class="toolbar-left">
        <h2>Contact Messages</h2>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($contacts && $contacts->num_rows > 0): ?>
                <?php while ($row = $contacts->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['contact_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo truncateText($row['subject'], 30); ?></td>
                        <td><?php echo getStatusBadge($row['status']); ?></td>
                        <td><?php echo formatDate($row['created_at']); ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="viewMessage(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-success" onclick="updateStatus(<?php echo $row['contact_id']; ?>, 'replied')">
                                <i class="fas fa-reply"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">No messages found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function viewMessage(data) {
    alert('From: ' + data.full_name + '\nEmail: ' + data.email + '\nSubject: ' + data.subject + '\n\nMessage:\n' + data.message);
}

function updateStatus(id, status) {
    if (!confirm('Mark this message as ' + status + '?')) return;
    
    const formData = new FormData();
    formData.append('action', 'update_status');
    formData.append('id', id);
    formData.append('status', status);
    
    fetch('<?php echo ADMIN_URL; ?>includes/contact_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}
</script>

<?php include 'includes/footer.php'; ?>