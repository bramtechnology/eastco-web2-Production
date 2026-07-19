<?php
// =============================================
// Update Data - CRUD Update Operation
// Member 5: Ibrahimu Shaibu Atengwike (EASTC/BDTS/26/04166)
// =============================================

require_once 'config.php';

// Set response header to JSON
header('Content-Type: application/json');

// Get the action parameter
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Function to update announcement
function updateAnnouncement($conn, $data) {
    $id = intval($data['id']);
    $title = $conn->real_escape_string($data['title']);
    $content = $conn->real_escape_string($data['content']);
    $priority = $conn->real_escape_string($data['priority']);
    $is_active = isset($data['is_active']) ? intval($data['is_active']) : 1;
    $expiry_date = !empty($data['expiry_date']) ? "'" . $conn->real_escape_string($data['expiry_date']) . "'" : "NULL";
    
    $sql = "UPDATE announcements 
            SET title = '$title', 
                content = '$content', 
                priority = '$priority', 
                is_active = $is_active,
                expiry_date = $expiry_date,
                updated_at = CURRENT_TIMESTAMP
            WHERE announcement_id = $id";
    
    if ($conn->query($sql)) {
        return ['success' => true, 'message' => 'Announcement updated successfully'];
    } else {
        return ['success' => false, 'error' => $conn->error];
    }
}

// Function to update event
function updateEvent($conn, $data) {
    $id = intval($data['id']);
    $event_title = $conn->real_escape_string($data['event_title']);
    $event_description = $conn->real_escape_string($data['event_description']);
    $event_date = $conn->real_escape_string($data['event_date']);
    $event_time = !empty($data['event_time']) ? "'" . $conn->real_escape_string($data['event_time']) . "'" : "NULL";
    $location = $conn->real_escape_string($data['location']);
    $event_type = $conn->real_escape_string($data['event_type']);
    
    $sql = "UPDATE events 
            SET event_title = '$event_title', 
                event_description = '$event_description', 
                event_date = '$event_date', 
                event_time = $event_time, 
                location = '$location', 
                event_type = '$event_type',
                updated_at = CURRENT_TIMESTAMP
            WHERE event_id = $id";
    
    if ($conn->query($sql)) {
        return ['success' => true, 'message' => 'Event updated successfully'];
    } else {
        return ['success' => false, 'error' => $conn->error];
    }
}

// Route the request based on action
switch ($action) {
    case 'announcement':
        echo json_encode(updateAnnouncement($conn, $_POST));
        break;
        
    case 'event':
        echo json_encode(updateEvent($conn, $_POST));
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action specified']);
        break;
}

$conn->close();
?>