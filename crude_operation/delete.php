<?php
// =============================================
// Delete Data - CRUD Delete Operation
// Member 5: Ibrahimu Shaibu Atengwike (EASTC/BDTS/26/04166)
// =============================================

require_once 'config.php';

// Set response header to JSON
header('Content-Type: application/json');

// Get the action parameter
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Function to delete announcement
function deleteAnnouncement($conn, $id) {
    $id = intval($id);
    $sql = "DELETE FROM announcements WHERE announcement_id = $id";
    
    if ($conn->query($sql)) {
        return ['success' => true, 'message' => 'Announcement deleted successfully'];
    } else {
        return ['success' => false, 'error' => $conn->error];
    }
}

// Function to delete event
function deleteEvent($conn, $id) {
    $id = intval($id);
    $sql = "DELETE FROM events WHERE event_id = $id";
    
    if ($conn->query($sql)) {
        return ['success' => true, 'message' => 'Event deleted successfully'];
    } else {
        return ['success' => false, 'error' => $conn->error];
    }
}

// Function to delete event registration
function deleteRegistration($conn, $id) {
    $id = intval($id);
    $sql = "DELETE FROM event_registrations WHERE registration_id = $id";
    
    if ($conn->query($sql)) {
        return ['success' => true, 'message' => 'Registration cancelled successfully'];
    } else {
        return ['success' => false, 'error' => $conn->error];
    }
}

// Route the request based on action
switch ($action) {
    case 'announcement':
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        echo json_encode(deleteAnnouncement($conn, $id));
        break;
        
    case 'event':
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        echo json_encode(deleteEvent($conn, $id));
        break;
        
    case 'registration':
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        echo json_encode(deleteRegistration($conn, $id));
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action specified']);
        break;
}

$conn->close();
?>