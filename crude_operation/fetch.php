<?php
// =============================================
// Fetch Data for CRUD Operations
// Member 5: Ibrahimu Shaibu Atengwike (EASTC/BDTS/26/04166)
// =============================================

require_once 'config.php';

// Set response header to JSON
header('Content-Type: application/json');

// Get the action parameter
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Function to fetch all announcements
function fetchAnnouncements($conn) {
    $sql = "SELECT announcement_id, title, content, priority, is_active, expiry_date, created_at 
            FROM announcements 
            WHERE is_active = TRUE 
            ORDER BY 
                CASE priority 
                    WHEN 'urgent' THEN 1 
                    WHEN 'high' THEN 2 
                    WHEN 'medium' THEN 3 
                    WHEN 'low' THEN 4 
                END, 
                created_at DESC";
    
    $result = $conn->query($sql);
    $data = array();
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

// Function to fetch all events
function fetchEvents($conn, $type = 'all') {
    $sql = "SELECT event_id, event_title, event_description, event_date, event_time, location, event_type 
            FROM events";
    
    if ($type == 'upcoming') {
        $sql .= " WHERE event_type = 'upcoming' AND event_date >= CURDATE() ORDER BY event_date ASC";
    } elseif ($type == 'past') {
        $sql .= " WHERE event_type = 'past' OR event_date < CURDATE() ORDER BY event_date DESC";
    } else {
        $sql .= " ORDER BY 
                    CASE 
                        WHEN event_type = 'upcoming' AND event_date >= CURDATE() THEN 1 
                        WHEN event_type = 'ongoing' THEN 2 
                        ELSE 3 
                    END, 
                    event_date ASC";
    }
    
    $result = $conn->query($sql);
    $data = array();
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

// Function to fetch all leaders
function fetchLeaders($conn) {
    $sql = "SELECT leader_id, full_name, position, bio, email, phone, profile_image 
            FROM leaders 
            WHERE is_active = TRUE 
            ORDER BY order_priority ASC";
    
    $result = $conn->query($sql);
    $data = array();
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

// Function to fetch all gallery images
function fetchGallery($conn, $category = 'all') {
    $sql = "SELECT gallery_id, image_title, image_path, alt_text, category 
            FROM gallery";
    
    if ($category != 'all') {
        $sql .= " WHERE category = '" . $conn->real_escape_string($category) . "'";
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    $data = array();
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

// Function to fetch services
function fetchServices($conn) {
    $sql = "SELECT service_id, service_name, service_description, icon_class 
            FROM services 
            WHERE is_active = TRUE 
            ORDER BY service_name ASC";
    
    $result = $conn->query($sql);
    $data = array();
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

// Route the request based on action
switch ($action) {
    case 'announcements':
        echo json_encode(fetchAnnouncements($conn));
        break;
        
    case 'events':
        $type = isset($_GET['type']) ? $_GET['type'] : 'all';
        echo json_encode(fetchEvents($conn, $type));
        break;
        
    case 'leaders':
        echo json_encode(fetchLeaders($conn));
        break;
        
    case 'gallery':
        $category = isset($_GET['category']) ? $_GET['category'] : 'all';
        echo json_encode(fetchGallery($conn, $category));
        break;
        
    case 'services':
        echo json_encode(fetchServices($conn));
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action specified']);
        break;
}

$conn->close();
?>
