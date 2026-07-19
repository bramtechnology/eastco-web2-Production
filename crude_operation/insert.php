<?php
// =============================================
// Insert Data - CRUD Create Operation
// Member 5: Ibrahimu Shaibu Atengwike (EASTC/BDTS/26/04166)
// =============================================

require_once 'config.php';

// Set response header to JSON
header('Content-Type: application/json');

// Get the action parameter
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Function to insert announcement
function insertAnnouncement($conn, $data) {
    $title = $conn->real_escape_string($data['title']);
    $content = $conn->real_escape_string($data['content']);
    $priority = $conn->real_escape_string($data['priority']);
    $expiry_date = !empty($data['expiry_date']) ? "'" . $conn->real_escape_string($data['expiry_date']) . "'" : "NULL";
    
    $sql = "INSERT INTO announcements (title, content, priority, expiry_date) 
            VALUES ('$title', '$content', '$priority', $expiry_date)";
    
    if ($conn->query($sql)) {
        return ['success' => true, 'id' => $conn->insert_id, 'message' => 'Announcement added successfully'];
    } else {
        return ['success' => false, 'error' => $conn->error];
    }
}

// Function to insert event
function insertEvent($conn, $data) {
    $event_title = $conn->real_escape_string($data['event_title']);
    $event_description = $conn->real_escape_string($data['event_description']);
    $event_date = $conn->real_escape_string($data['event_date']);
    $event_time = !empty($data['event_time']) ? "'" . $conn->real_escape_string($data['event_time']) . "'" : "NULL";
    $location = $conn->real_escape_string($data['location']);
    $event_type = $conn->real_escape_string($data['event_type']);
    
    $sql = "INSERT INTO events (event_title, event_description, event_date, event_time, location, event_type) 
            VALUES ('$event_title', '$event_description', '$event_date', $event_time, '$location', '$event_type')";
    
    if ($conn->query($sql)) {
        return ['success' => true, 'id' => $conn->insert_id, 'message' => 'Event added successfully'];
    } else {
        return ['success' => false, 'error' => $conn->error];
    }
}

// Function to insert leader
function insertLeader($conn, $data) {
    $full_name = $conn->real_escape_string($data['full_name']);
    $position = $conn->real_escape_string($data['position']);
    $bio = $conn->real_escape_string($data['bio']);
    $email = $conn->real_escape_string($data['email']);
    $phone = !empty($data['phone']) ? "'" . $conn->real_escape_string($data['phone']) . "'" : "NULL";
    $order_priority = isset($data['order_priority']) ? intval($data['order_priority']) : 0;
    
    $sql = "INSERT INTO leaders (full_name, position, bio, email, phone, order_priority) 
            VALUES ('$full_name', '$position', '$bio', '$email', $phone, $order_priority)";
    
    if ($conn->query($sql)) {
        return ['success' => true, 'id' => $conn->insert_id, 'message' => 'Leader added successfully'];
    } else {
        return ['success' => false, 'error' => $conn->error];
    }
}

// Function to insert event registration
function insertEventRegistration($conn, $data) {
    $event_id = intval($data['event_id']);
    $full_name = $conn->real_escape_string($data['full_name']);
    $email = $conn->real_escape_string($data['email']);
    $phone = !empty($data['phone']) ? "'" . $conn->real_escape_string($data['phone']) . "'" : "NULL";
    $registration_no = !empty($data['registration_no']) ? "'" . $conn->real_escape_string($data['registration_no']) . "'" : "NULL";
    
    $sql = "INSERT INTO event_registrations (event_id, full_name, email, phone, registration_no) 
            VALUES ($event_id, '$full_name', '$email', $phone, $registration_no)";
    
    if ($conn->query($sql)) {
        return ['success' => true, 'id' => $conn->insert_id, 'message' => 'Registration successful'];
    } else {
        return ['success' => false, 'error' => $conn->error];
    }
}

// Route the request based on action
switch ($action) {
    case 'announcement':
        echo json_encode(insertAnnouncement($conn, $_POST));
        break;
        
    case 'event':
        echo json_encode(insertEvent($conn, $_POST));
        break;
        
    case 'leader':
        echo json_encode(insertLeader($conn, $_POST));
        break;
        
    case 'registration':
        echo json_encode(insertEventRegistration($conn, $_POST));
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action specified']);
        break;
}

$conn->close();
?>