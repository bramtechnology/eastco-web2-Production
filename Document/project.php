EASTCSO Web Portal - Complete System Code

I'll create a complete web portal system based on the assignment distribution in the PDF. This includes all HTML pages, CSS styling, JavaScript, PHP backend, and database schema.

Project Structure

```
eastcso-portal/
├── index.html
├── about.html
├── leaders.html
├── events.html
├── announcements.html
├── gallery.html
├── contact.html
├── services.html
├── style.css
├── script.js
├── php/
│   ├── config.php
│   ├── fetch.php
│   ├── insert.php
│   ├── update.php
│   ├── delete.php
│   └── contact.php
├── sql/
│   └── database.sql
└── images/
    └── (placeholder images)
```

---

1. DATABASE SCHEMA (Member 10 - Muhsin Haji Said)

sql/database.sql

```sql
-- =============================================
-- EASTCSO Web Portal Database Schema
-- Designed by: Muhsin Haji Said (EASTC/BDTS/26/03822)
-- =============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS eastcso_portal;
USE eastcso_portal;

-- =============================================
-- TABLE: users
-- =============================================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'member', 'student') DEFAULT 'student',
    registration_no VARCHAR(50) UNIQUE,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: events
-- =============================================
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_title VARCHAR(200) NOT NULL,
    event_description TEXT,
    event_date DATE NOT NULL,
    event_time TIME,
    location VARCHAR(200) NOT NULL,
    event_type ENUM('past', 'upcoming', 'ongoing') DEFAULT 'upcoming',
    image_url VARCHAR(500),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- =============================================
-- TABLE: announcements
-- =============================================
CREATE TABLE announcements (
    announcement_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    is_active BOOLEAN DEFAULT TRUE,
    expiry_date DATE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- =============================================
-- TABLE: leaders
-- =============================================
CREATE TABLE leaders (
    leader_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    bio TEXT,
    email VARCHAR(100),
    phone VARCHAR(20),
    profile_image VARCHAR(500),
    order_priority INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: services
-- =============================================
CREATE TABLE services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100) NOT NULL,
    service_description TEXT NOT NULL,
    icon_class VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: gallery
-- =============================================
CREATE TABLE gallery (
    gallery_id INT AUTO_INCREMENT PRIMARY KEY,
    image_title VARCHAR(200) NOT NULL,
    image_path VARCHAR(500) NOT NULL,
    alt_text VARCHAR(200),
    category VARCHAR(50),
    event_id INT,
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE SET NULL,
    FOREIGN KEY (uploaded_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- =============================================
-- TABLE: contacts
-- =============================================
CREATE TABLE contacts (
    contact_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: feedback
-- =============================================
CREATE TABLE feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    feedback_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: event_registrations
-- =============================================
CREATE TABLE event_registrations (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    registration_no VARCHAR(50),
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- =============================================
-- SAMPLE DATA INSERTION
-- =============================================

-- Insert sample leaders
INSERT INTO leaders (full_name, position, bio, email, order_priority) VALUES
('Dr. John M. Kihwelo', 'Principal - EASTC', 'Dr. Kihwelo is the Principal of the Eastern Africa Statistical Training Centre with over 20 years of experience in statistics and higher education administration.', 'principal@eastc.ac.tz', 1),
('Prof. Sarah E. Ngalomba', 'Deputy Principal - Academics', 'Prof. Ngalomba oversees all academic affairs at EASTC and is a renowned researcher in statistical methodologies.', 'dpa@eastc.ac.tz', 2),
('Dr. Abdul R. Juma', 'Head - Department of Statistics', 'Dr. Juma leads the Department of Statistics and coordinates all statistical training programs at EASTC.', 'hod.stats@eastc.ac.tz', 3);

-- Insert sample services
INSERT INTO services (service_name, service_description, icon_class) VALUES
('Academic Advising', 'Professional academic guidance and course selection support for all students.', 'fa-graduation-cap'),
('Career Services', 'Career counseling, job placement assistance, and internship coordination services.', 'fa-briefcase'),
('Student Counseling', 'Confidential counseling services for personal, academic, and career-related matters.', 'fa-heart'),
('Library Services', 'Access to comprehensive statistical resources, research databases, and study spaces.', 'fa-book'),
('IT Support', 'Technical support for students including computer lab access and online learning platforms.', 'fa-laptop');

-- Insert sample events
INSERT INTO events (event_title, event_description, event_date, event_time, location, event_type) VALUES
('EASTCSO Annual General Meeting 2026', 'The Annual General Meeting of the Eastern Africa Statistical Training Centre Student Organization.', '2026-07-15', '09:00:00', 'EASTC Main Hall', 'upcoming'),
('Statistical Research Symposium', 'Annual symposium showcasing student research projects and statistical innovations.', '2026-06-30', '10:00:00', 'Conference Room A', 'upcoming'),
('Career Development Workshop', 'Workshop on career development skills for statisticians and data scientists.', '2026-06-10', '14:00:00', 'EASTC Computer Lab', 'past'),
('EASTCSO Sports Week 2026', 'Week-long sports activities and competitions for EASTC students.', '2026-05-20', '08:00:00', 'EASTC Sports Ground', 'past');

-- Insert sample announcements
INSERT INTO announcements (title, content, priority, is_active) VALUES
('Registration for New Academic Year', 'Registration for the 2026/2027 academic year is now open. All students are required to register by July 31, 2026.', 'high', TRUE),
('EASTCSO Leadership Applications', 'Applications for EASTCSO leadership positions for the 2026/2027 term are now being accepted. Deadline: July 5, 2026.', 'urgent', TRUE),
('Library Extended Hours', 'The library will be open from 7:00 AM to 10:00 PM during exam period. Extended hours begin June 1, 2026.', 'medium', TRUE),
('New Course Offerings', 'EASTC is proud to announce new courses in Data Science and Machine Learning starting August 2026.', 'high', TRUE);

-- Insert sample gallery images
INSERT INTO gallery (image_title, image_path, alt_text, category) VALUES
('EASTC Campus Main Building', 'images/campus1.jpg', 'EASTC Main Building', 'campus'),
('EASTCSO Leadership Team 2026', 'images/leaders2026.jpg', 'EASTCSO Leadership Team', 'leaders'),
('Statistical Research Symposium 2026', 'images/symposium2026.jpg', 'Research Symposium', 'events'),
('Sports Week 2026 Opening Ceremony', 'images/sports2026.jpg', 'Sports Week', 'events'),
('EASTC Computer Lab', 'images/lab.jpg', 'Computer Lab', 'campus');
```

---

2. PHP BACKEND (Member 5 - Ibrahimu Shaibu Atengwike)

php/config.php

```php
<?php
// =============================================
// Database Configuration
// Member 5: Ibrahimu Shaibu Atengwike (EASTC/BDTS/26/04166)
// =============================================

// Database connection settings
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'eastcso_portal');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Enable error reporting for development (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Base URL for the application
define('BASE_URL', 'http://localhost/eastcso-portal/');
?>
```

php/fetch.php

```php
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
```

php/insert.php

```php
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
```

php/update.php

```php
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
```

php/delete.php

```php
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
```

php/contact.php

```php
<?php
// =============================================
// Contact Form Handler
// Member 6: Daud Mustafa Daud (EASTC/BDTS/26/04206)
// =============================================

require_once 'config.php';

// Set response header to JSON
header('Content-Type: application/json');

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    // Validate inputs
    $errors = array();
    
    if (empty($full_name)) {
        $errors[] = 'Full name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    if (count($errors) > 0) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }
    
    // Insert into database
    $sql = "INSERT INTO contacts (full_name, email, subject, message, ip_address) 
            VALUES ('$full_name', '$email', '$subject', '$message', '$ip_address')";
    
    if ($conn->query($sql)) {
        // Send email notification (in production)
        $to = 'eastcso@eastc.ac.tz';
        $email_subject = 'New Contact Form Message: ' . $subject;
        $email_body = "Name: $full_name\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $email\r\nReply-To: $email";
        
        // Uncomment in production
        // mail($to, $email_subject, $email_body, $headers);
        
        echo json_encode(['success' => true, 'message' => 'Your message has been sent successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to send message. Please try again.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}

$conn->close();
?>
```

---

3. JAVASCRIPT (Member 5 - Ibrahimu Shaibu Atengwike)

script.js

```javascript
// =============================================
// JavaScript for EASTCSO Web Portal
// Member 5: Ibrahimu Shaibu Atengwike (EASTC/BDTS/26/04166)
// Member 7: Salma Maulidi Saidi (EASTC/BDTS/26/04375) - Gallery functions
// Member 6: Daud Mustafa Daud (EASTC/BDTS/26/04206) - Form validation
// =============================================

// =============================================
// DOM Ready Function
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    // Load dynamic content based on page
    const page = document.body.dataset.page || '';
    
    switch(page) {
        case 'index':
            loadAnnouncements();
            loadUpcomingEvents();
            break;
        case 'announcements':
            loadAnnouncements();
            initCRUD();
            break;
        case 'events':
            loadAllEvents();
            initEventCRUD();
            break;
        case 'leaders':
            loadLeaders();
            break;
        case 'gallery':
            loadGallery();
            initGallerySlider();
            break;
        case 'contact':
            initContactForm();
            initRegistrationForm();
            break;
        case 'services':
            loadServices();
            break;
        default:
            // Load announcements if present on any page
            if (document.getElementById('announcements-container')) {
                loadAnnouncements();
            }
            break;
    }
    
    // Mobile menu toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
});

// =============================================
// API Base URL
// =============================================
const API_URL = 'http://localhost/eastcso-portal/php/';

// =============================================
// ANNOUNCEMENTS FUNCTIONS
// =============================================
function loadAnnouncements() {
    const container = document.getElementById('announcements-container');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading announcements...</div>';
    
    fetch(`${API_URL}fetch.php?action=announcements`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No announcements available.</div>';
                return;
            }
            
            let html = '';
            data.forEach(item => {
                const priorityClass = item.priority.toLowerCase();
                const date = new Date(item.created_at).toLocaleDateString();
                html += `
                    <div class="announcement-card priority-${priorityClass}">
                        <div class="announcement-header">
                            <h3>${escapeHtml(item.title)}</h3>
                            <span class="priority-badge ${priorityClass}">${item.priority}</span>
                        </div>
                        <p>${escapeHtml(item.content)}</p>
                        <div class="announcement-footer">
                            <span class="announcement-date">${date}</span>
                            ${item.expiry_date ? `<span class="expiry-date">Expires: ${new Date(item.expiry_date).toLocaleDateString()}</span>` : ''}
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading announcements: ${error.message}</div>`;
        });
}

// =============================================
// EVENTS FUNCTIONS
// =============================================
function loadUpcomingEvents() {
    const container = document.getElementById('upcoming-events');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading events...</div>';
    
    fetch(`${API_URL}fetch.php?action=events&type=upcoming`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No upcoming events.</div>';
                return;
            }
            
            let html = '';
            data.slice(0, 3).forEach(item => {
                const eventDate = new Date(item.event_date).toLocaleDateString('en-US', {
                    weekday: 'short',
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                });
                html += `
                    <div class="event-card">
                        <div class="event-date-badge">
                            <span class="event-day">${new Date(item.event_date).getDate()}</span>
                            <span class="event-month">${new Date(item.event_date).toLocaleString('default', { month: 'short' })}</span>
                        </div>
                        <div class="event-info">
                            <h4>${escapeHtml(item.event_title)}</h4>
                            <p><i class="fas fa-map-marker-alt"></i> ${escapeHtml(item.location)}</p>
                            ${item.event_time ? `<p><i class="fas fa-clock"></i> ${item.event_time}</p>` : ''}
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading events: ${error.message}</div>`;
        });
}

function loadAllEvents() {
    const container = document.getElementById('all-events');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading events...</div>';
    
    fetch(`${API_URL}fetch.php?action=events&type=all`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No events available.</div>';
                return;
            }
            
            let html = '';
            data.forEach(item => {
                const eventDate = new Date(item.event_date).toLocaleDateString('en-US', {
                    weekday: 'long',
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric'
                });
                const isUpcoming = item.event_type === 'upcoming' || new Date(item.event_date) >= new Date();
                html += `
                    <div class="event-item ${isUpcoming ? 'upcoming' : 'past'}">
                        <div class="event-item-date">
                            <span>${eventDate}</span>
                            <span class="event-type-badge ${item.event_type}">${item.event_type}</span>
                        </div>
                        <h3>${escapeHtml(item.event_title)}</h3>
                        <p>${escapeHtml(item.event_description || '')}</p>
                        <div class="event-meta">
                            <span><i class="fas fa-map-marker-alt"></i> ${escapeHtml(item.location)}</span>
                            ${item.event_time ? `<span><i class="fas fa-clock"></i> ${item.event_time}</span>` : ''}
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading events: ${error.message}</div>`;
        });
}

// =============================================
// LEADERS FUNCTIONS
// =============================================
function loadLeaders() {
    const container = document.getElementById('leaders-container');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading leaders...</div>';
    
    fetch(`${API_URL}fetch.php?action=leaders`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No leaders available.</div>';
                return;
            }
            
            let html = '';
            data.forEach(item => {
                html += `
                    <div class="leader-card">
                        <div class="leader-image">
                            <img src="${item.profile_image || 'images/default-avatar.png'}" alt="${escapeHtml(item.full_name)}">
                        </div>
                        <div class="leader-info">
                            <h3>${escapeHtml(item.full_name)}</h3>
                            <h4>${escapeHtml(item.position)}</h4>
                            <p>${escapeHtml(item.bio || '')}</p>
                            <div class="leader-contact">
                                ${item.email ? `<a href="mailto:${item.email}"><i class="fas fa-envelope"></i></a>` : ''}
                                ${item.phone ? `<a href="tel:${item.phone}"><i class="fas fa-phone"></i></a>` : ''}
                            </div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading leaders: ${error.message}</div>`;
        });
}

// =============================================
// GALLERY FUNCTIONS (Member 7 - Salma Maulidi Saidi)
// =============================================
function loadGallery() {
    const container = document.getElementById('gallery-container');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading gallery...</div>';
    
    fetch(`${API_URL}fetch.php?action=gallery`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No gallery images available.</div>';
                return;
            }
            
            let html = '';
            data.forEach(item => {
                html += `
                    <div class="gallery-item" data-category="${escapeHtml(item.category)}">
                        <img src="${escapeHtml(item.image_path)}" alt="${escapeHtml(item.alt_text || item.image_title)}">
                        <div class="gallery-overlay">
                            <h4>${escapeHtml(item.image_title)}</h4>
                            <span class="gallery-category">${escapeHtml(item.category || 'General')}</span>
                            <button class="view-btn" onclick="openLightbox('${escapeHtml(item.image_path)}', '${escapeHtml(item.image_title)}')">
                                <i class="fas fa-search-plus"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading gallery: ${error.message}</div>`;
        });
}

// Lightbox functionality
function openLightbox(imagePath, title) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxTitle = document.getElementById('lightbox-title');
    
    if (lightbox && lightboxImage) {
        lightboxImage.src = imagePath;
        if (lightboxTitle) lightboxTitle.textContent = title;
        lightbox.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
        lightbox.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Gallery slider functionality
function initGallerySlider() {
    // This can be expanded for a full slider
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach(item => {
        item.addEventListener('click', function() {
            const img = this.querySelector('img');
            const title = this.querySelector('.gallery-overlay h4');
            if (img && title) {
                openLightbox(img.src, title.textContent);
            }
        });
    });
}

// =============================================
// SERVICES FUNCTIONS
// =============================================
function loadServices() {
    const container = document.getElementById('services-container');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading services...</div>';
    
    fetch(`${API_URL}fetch.php?action=services`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No services available.</div>';
                return;
            }
            
            let html = '';
            data.forEach(item => {
                html += `
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas ${item.icon_class || 'fa-star'}"></i>
                        </div>
                        <h3>${escapeHtml(item.service_name)}</h3>
                        <p>${escapeHtml(item.service_description)}</p>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading services: ${error.message}</div>`;
        });
}

// =============================================
// CRUD OPERATIONS (Member 5 - Ibrahimu Shaibu Atengwike)
// =============================================
function initCRUD() {
    const addForm = document.getElementById('add-announcement-form');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addAnnouncement(this);
        });
    }
    
    const deleteButtons = document.querySelectorAll('.delete-announcement');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            if (confirm('Are you sure you want to delete this announcement?')) {
                deleteAnnouncement(id);
            }
        });
    });
}

function addAnnouncement(form) {
    const formData = new FormData(form);
    formData.append('action', 'announcement');
    
    fetch(`${API_URL}insert.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            form.reset();
            loadAnnouncements();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

function deleteAnnouncement(id) {
    const formData = new FormData();
    formData.append('action', 'announcement');
    formData.append('id', id);
    
    fetch(`${API_URL}delete.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            loadAnnouncements();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

function initEventCRUD() {
    const addForm = document.getElementById('add-event-form');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addEvent(this);
        });
    }
}

function addEvent(form) {
    const formData = new FormData(form);
    formData.append('action', 'event');
    
    fetch(`${API_URL}insert.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            form.reset();
            loadAllEvents();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

// =============================================
// FORM HANDLING (Member 6 - Daud Mustafa Daud)
// =============================================
function initContactForm() {
    const form = document.getElementById('contact-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (validateContactForm(this)) {
                submitContactForm(this);
            }
        });
    }
}

function validateContactForm(form) {
    const fullName = form.querySelector('[name="full_name"]');
    const email = form.querySelector('[name="email"]');
    const subject = form.querySelector('[name="subject"]');
    const message = form.querySelector('[name="message"]');
    
    let isValid = true;
    let errorMessages = [];
    
    // Reset error states
    form.querySelectorAll('.form-error').forEach(el => el.textContent = '');
    form.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
    
    // Validate full name
    if (!fullName.value.trim()) {
        errorMessages.push('Full name is required');
        fullName.classList.add('error');
        const errorEl = fullName.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Full name is required';
        isValid = false;
    }
    
    // Validate email
    if (!email.value.trim() || !isValidEmail(email.value)) {
        errorMessages.push('Valid email is required');
        email.classList.add('error');
        const errorEl = email.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Valid email is required';
        isValid = false;
    }
    
    // Validate subject
    if (!subject.value.trim()) {
        errorMessages.push('Subject is required');
        subject.classList.add('error');
        const errorEl = subject.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Subject is required';
        isValid = false;
    }
    
    // Validate message
    if (!message.value.trim()) {
        errorMessages.push('Message is required');
        message.classList.add('error');
        const errorEl = message.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Message is required';
        isValid = false;
    }
    
    if (!isValid) {
        const errorContainer = form.querySelector('.form-errors');
        if (errorContainer) {
            errorContainer.innerHTML = errorMessages.map(msg => `<div class="error-message">${msg}</div>`).join('');
            errorContainer.style.display = 'block';
        }
    }
    
    return isValid;
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function submitContactForm(form) {
    const formData = new FormData(form);
    
    fetch(`${API_URL}contact.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            form.reset();
            const successEl = form.querySelector('.form-success');
            if (successEl) successEl.style.display = 'block';
            const errorContainer = form.querySelector('.form-errors');
            if (errorContainer) errorContainer.style.display = 'none';
        } else {
            const errorContainer = form.querySelector('.form-errors');
            if (errorContainer) {
                const errors = data.errors || [data.error || 'An error occurred'];
                errorContainer.innerHTML = errors.map(msg => `<div class="error-message">${msg}</div>`).join('');
                errorContainer.style.display = 'block';
            }
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

// Event Registration Form
function initRegistrationForm() {
    const form = document.getElementById('registration-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (validateRegistrationForm(this)) {
                submitRegistrationForm(this);
            }
        });
    }
}

function validateRegistrationForm(form) {
    const fullName = form.querySelector('[name="full_name"]');
    const email = form.querySelector('[name="email"]');
    const phone = form.querySelector('[name="phone"]');
    
    let isValid = true;
    
    // Reset errors
    form.querySelectorAll('.form-error').forEach(el => el.textContent = '');
    form.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
    
    if (!fullName.value.trim()) {
        fullName.classList.add('error');
        const errorEl = fullName.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Full name is required';
        isValid = false;
    }
    
    if (!email.value.trim() || !isValidEmail(email.value)) {
        email.classList.add('error');
        const errorEl = email.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Valid email is required';
        isValid = false;
    }
    
    if (phone.value.trim() && !isValidPhone(phone.value)) {
        phone.classList.add('error');
        const errorEl = phone.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Invalid phone number';
        isValid = false;
    }
    
    return isValid;
}

function isValidPhone(phone) {
    const re = /^[\+\d\s\-()]{10,15}$/;
    return re.test(phone);
}

function submitRegistrationForm(form) {
    const formData = new FormData(form);
    formData.append('action', 'registration');
    
    fetch(`${API_URL}insert.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            form.reset();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

// =============================================
// UTILITY FUNCTIONS
// =============================================
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close lightbox on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Close lightbox on background click
document.addEventListener('click', function(e) {
    const lightbox = document.getElementById('lightbox');
    if (lightbox && e.target === lightbox) {
        closeLightbox();
    }
});

// =============================================
// COUNTDOWN TIMER (Member 3 - Restuter Emmanuel Makidika)
// =============================================
function startCountdown(targetDate, elementId) {
    const target = new Date(targetDate).getTime();
    const element = document.getElementById(elementId);
    
    if (!element) return;
    
    function updateTimer() {
        const now = new Date().getTime();
        const distance = target - now;
        
        if (distance < 0) {
            element.innerHTML = 'Event has started!';
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        element.innerHTML = `
            <div class="countdown">
                <div class="countdown-item"><span>${days}</span><label>Days</label></div>
                <div class="countdown-item"><span>${hours}</span><label>Hours</label></div>
                <div class="countdown-item"><span>${minutes}</span><label>Minutes</label></div>
                <div class="countdown-item"><span>${seconds}</span><label>Seconds</label></div>
            </div>
        `;
    }
    
    updateTimer();
    setInterval(updateTimer, 1000);
}
```

---

4. CSS STYLING (Member 2 - Tusajigwe Bariko Mwakitope)

style.css

```css
/* =============================================
   EASTCSO Web Portal - Main Stylesheet
   Member 2: Tusajigwe Bariko Mwakitope (EASTC/BDTS/26/04103)
   ============================================= */

/* =============================================
   CSS Variables - EASTC Theme Colors
   Navy Blue, White, Gold
   ============================================= */
:root {
    --navy: #1a2a4a;
    --navy-dark: #0d1b33;
    --navy-light: #2c4a7a;
    --gold: #c9a84c;
    --gold-light: #e8d5a3;
    --gold-dark: #a8893a;
    --white: #ffffff;
    --light-gray: #f5f6fa;
    --gray: #d0d4dc;
    --dark-gray: #6b7280;
    --text-color: #2d3748;
    --shadow: 0 4px 20px rgba(26, 42, 74, 0.15);
    --shadow-hover: 0 8px 30px rgba(26, 42, 74, 0.25);
    --border-radius: 8px;
    --transition: all 0.3s ease;
}

/* =============================================
   Global Reset & Base Styles
   ============================================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: var(--light-gray);
    color: var(--text-color);
    line-height: 1.6;
    display: grid;
    grid-template-rows: auto 1fr auto;
    min-height: 100vh;
}

a {
    text-decoration: none;
    color: var(--navy);
    transition: var(--transition);
}

a:hover {
    color: var(--gold);
}

ul {
    list-style: none;
}

img {
    max-width: 100%;
    height: auto;
}

/* =============================================
   GRID LAYOUT - Main Container
   display: grid; grid-template-columns: 2fr 1fr;
   ============================================= */
.grid-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    width: 100%;
}

/* Full width sections */
.full-width {
    grid-column: 1 / -1;
}

/* =============================================
   HEADER STYLES
   ============================================= */
header {
    background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 50%, var(--navy-light) 100%);
    color: var(--white);
    padding: 0 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.header-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    padding: 10px 0;
    flex-wrap: wrap;
}

.logo {
    display: flex;
    align-items: center;
    gap: 15px;
}

.logo img {
    height: 60px;
    width: 60px;
    object-fit: contain;
    border-radius: 50%;
    border: 2px solid var(--gold);
    padding: 3px;
}

.logo h1 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--white);
    letter-spacing: 1px;
}

.logo h1 span {
    color: var(--gold);
}

.logo .subtitle {
    font-size: 0.8rem;
    color: var(--gold-light);
    display: block;
    font-weight: 300;
}

/* =============================================
   NAVIGATION BAR
   ============================================= */
nav {
    display: flex;
    align-items: center;
}

.nav-menu {
    display: flex;
    gap: 5px;
    align-items: center;
}

.nav-menu li a {
    color: var(--white);
    padding: 10px 16px;
    border-radius: 5px;
    font-size: 0.95rem;
    font-weight: 500;
    transition: var(--transition);
    position: relative;
}

.nav-menu li a:hover,
.nav-menu li a.active {
    background-color: rgba(201, 168, 76, 0.2);
    color: var(--gold);
}

.nav-menu li a.active::after {
    content: '';
    position: absolute;
    bottom: 5px;
    left: 50%;
    transform: translateX(-50%);
    width: 20px;
    height: 2px;
    background-color: var(--gold);
}

.nav-menu li a:hover::after {
    content: '';
    position: absolute;
    bottom: 5px;
    left: 50%;
    transform: translateX(-50%);
    width: 20px;
    height: 2px;
    background-color: var(--gold);
}

.menu-toggle {
    display: none;
    flex-direction: column;
    cursor: pointer;
    padding: 5px;
    background: none;
    border: none;
}

.menu-toggle span {
    width: 25px;
    height: 3px;
    background: var(--white);
    margin: 3px 0;
    border-radius: 3px;
    transition: var(--transition);
}

/* =============================================
   MAIN CONTENT
   ============================================= */
main {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    width: 100%;
}

/* =============================================
   HERO / BANNER SECTION
   ============================================= */
.hero {
    background: linear-gradient(135deg, var(--navy-dark), var(--navy-light));
    color: var(--white);
    padding: 60px 40px;
    border-radius: var(--border-radius);
    margin-bottom: 30px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(201, 168, 76, 0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.hero h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    position: relative;
}

.hero h2 span {
    color: var(--gold);
}

.hero p {
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto 25px;
    opacity: 0.9;
    position: relative;
}

.btn {
    display: inline-block;
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: var(--transition);
    font-size: 1rem;
    text-align: center;
}

.btn-primary {
    background: var(--gold);
    color: var(--navy-dark);
}

.btn-primary:hover {
    background: var(--gold-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(201, 168, 76, 0.4);
}

.btn-secondary {
    background: transparent;
    color: var(--white);
    border: 2px solid var(--white);
}

.btn-secondary:hover {
    background: var(--white);
    color: var(--navy);
    transform: translateY(-2px);
}

/* =============================================
   SECTION HEADERS
   ============================================= */
.section-title {
    font-size: 1.8rem;
    color: var(--navy);
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 3px solid var(--gold);
    display: inline-block;
}

.section-subtitle {
    color: var(--dark-gray);
    margin-bottom: 25px;
    font-size: 1.1rem;
}

/* =============================================
   ANNOUNCEMENT CARDS
   ============================================= */
.announcement-card {
    background: var(--white);
    border-radius: var(--border-radius);
    padding: 20px;
    margin-bottom: 15px;
    box-shadow: var(--shadow);
    border-left: 4px solid var(--gold);
    transition: var(--transition);
}

.announcement-card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-2px);
}

.announcement-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 10px;
}

.announcement-header h3 {
    color: var(--navy);
    font-size: 1.1rem;
    flex: 1;
}

.priority-badge {
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.priority-urgent { border-left-color: #e53e3e; }
.priority-high { border-left-color: #ed8936; }
.priority-medium { border-left-color: #ecc94b; }
.priority-low { border-left-color: #48bb78; }

.priority-badge.urgent { background: #fee2e2; color: #991b1b; }
.priority-badge.high { background: #feebc8; color: #7b341e; }
.priority-badge.medium { background: #fefcbf; color: #744210; }
.priority-badge.low { background: #d4edda; color: #155724; }

.announcement-card p {
    color: var(--dark-gray);
    margin-bottom: 10px;
    font-size: 0.95rem;
}

.announcement-footer {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
    color: var(--dark-gray);
    border-top: 1px solid var(--gray);
    padding-top: 10px;
}

/* =============================================
   EVENT CARDS
   ============================================= */
.event-card {
    background: var(--white);
    border-radius: var(--border-radius);
    padding: 15px 20px;
    margin-bottom: 12px;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: var(--transition);
}

.event-card:hover {
    box-shadow: var(--shadow-hover);
}

.event-date-badge {
    background: var(--navy);
    color: var(--white);
    border-radius: var(--border-radius);
    padding: 8px 12px;
    text-align: center;
    min-width: 50px;
    flex-shrink: 0;
}

.event-day {
    font-size: 1.4rem;
    font-weight: 700;
    display: block;
}

.event-month {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.event-info h4 {
    color: var(--navy);
    font-size: 1rem;
    margin-bottom: 3px;
}

.event-info p {
    font-size: 0.85rem;
    color: var(--dark-gray);
    margin: 2px 0;
}

.event-info p i {
    width: 18px;
    color: var(--gold);
}

/* Full event list items */
.event-item {
    background: var(--white);
    border-radius: var(--border-radius);
    padding: 20px;
    margin-bottom: 15px;
    box-shadow: var(--shadow);
    border-left: 4px solid var(--navy);
    transition: var(--transition);
}

.event-item:hover {
    box-shadow: var(--shadow-hover);
}

.event-item.upcoming {
    border-left-color: var(--gold);
}

.event-item.past {
    border-left-color: var(--dark-gray);
    opacity: 0.8;
}

.event-item-date {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    font-weight: 500;
    color: var(--dark-gray);
}

.event-type-badge {
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.event-type-badge.upcoming {
    background: #d4edda;
    color: #155724;
}

.event-type-badge.past {
    background: #e2e3e5;
    color: #383d41;
}

.event-type-badge.ongoing {
    background: #cce5ff;
    color: #004085;
}

.event-item h3 {
    color: var(--navy);
    margin-bottom: 8px;
}

.event-item p {
    color: var(--dark-gray);
    margin-bottom: 10px;
}

.event-meta {
    display: flex;
    gap: 20px;
    font-size: 0.9rem;
    color: var(--dark-gray);
    flex-wrap: wrap;
}

.event-meta i {
    color: var(--gold);
    margin-right: 5px;
}

/* =============================================
   LEADERS CARDS
   ============================================= */
.leaders-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
}

.leader-card {
    background: var(--white);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    text-align: center;
}

.leader-card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-5px);
}

.leader-image {
    width: 100%;
    height: 220px;
    overflow: hidden;
    background: var(--light-gray);
}

.leader-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.leader-info {
    padding: 20px;
}

.leader-info h3 {
    color: var(--navy);
    font-size: 1.1rem;
    margin-bottom: 3px;
}

.leader-info h4 {
    color: var(--gold);
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 8px;
}

.leader-info p {
    color: var(--dark-gray);
    font-size: 0.9rem;
    margin-bottom: 12px;
}

.leader-contact {
    display: flex;
    justify-content: center;
    gap: 12px;
}

.leader-contact a {
    color: var(--navy);
    font-size: 1.1rem;
    padding: 8px;
    border-radius: 50%;
    background: var(--light-gray);
    transition: var(--transition);
}

.leader-contact a:hover {
    background: var(--gold);
    color: var(--white);
}

/* =============================================
   SERVICES CARDS
   ============================================= */
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 25px;
}

.service-card {
    background: var(--white);
    border-radius: var(--border-radius);
    padding: 25px 20px;
    text-align: center;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.service-card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-3px);
}

.service-icon {
    width: 60px;
    height: 60px;
    background: var(--navy);
    color: var(--gold);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 1.5rem;
}

.service-card h3 {
    color: var(--navy);
    font-size: 1rem;
    margin-bottom: 8px;
}

.service-card p {
    color: var(--dark-gray);
    font-size: 0.9rem;
}

/* =============================================
   GALLERY STYLES (Member 7 - Salma Maulidi Saidi)
   ============================================= */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
}

.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    cursor: pointer;
    aspect-ratio: 1 / 1;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.gallery-item:hover img {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(26, 42, 74, 0.9));
    color: var(--white);
    padding: 20px;
    transform: translateY(100%);
    transition: var(--transition);
}

.gallery-item:hover .gallery-overlay {
    transform: translateY(0);
}

.gallery-overlay h4 {
    font-size: 1rem;
    margin-bottom: 3px;
}

.gallery-overlay .gallery-category {
    font-size: 0.8rem;
    opacity: 0.8;
}

.view-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(201, 168, 76, 0.9);
    color: var(--white);
    border: none;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    cursor: pointer;
    transition: var(--transition);
    opacity: 0;
}

.gallery-item:hover .view-btn {
    opacity: 1;
}

.view-btn:hover {
    background: var(--gold);
    transform: scale(1.1);
}

/* =============================================
   LIGHTBOX
   ============================================= */
.lightbox {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    z-index: 2000;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

.lightbox-content {
    max-width: 80%;
    max-height: 80%;
    position: relative;
}

.lightbox-content img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.lightbox-close {
    position: absolute;
    top: -40px;
    right: 0;
    color: var(--white);
    font-size: 2rem;
    cursor: pointer;
    background: none;
    border: none;
    transition: var(--transition);
}

.lightbox-close:hover {
    color: var(--gold);
    transform: rotate(90deg);
}

.lightbox-title {
    color: var(--white);
    margin-top: 15px;
    font-size: 1.1rem;
}

/* =============================================
   FORMS STYLES (Member 6 - Daud Mustafa Daud)
   ============================================= */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 5px;
    color: var(--navy);
}

.form-group label .required {
    color: #e53e3e;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid var(--gray);
    border-radius: var(--border-radius);
    font-size: 1rem;
    transition: var(--transition);
    font-family: inherit;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: var(--gold);
    outline: none;
    box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.2);
}

.form-group input.error,
.form-group textarea.error {
    border-color: #e53e3e;
}

.form-group textarea {
    min-height: 120px;
    resize: vertical;
}

.form-error {
    color: #e53e3e;
    font-size: 0.85rem;
    margin-top: 5px;
    display: block;
}

.form-errors {
    background: #fee2e2;
    border: 1px solid #fca5a5;
    border-radius: var(--border-radius);
    padding: 12px 15px;
    margin-bottom: 15px;
    display: none;
}

.form-errors .error-message {
    color: #991b1b;
}

.form-success {
    background: #d4edda;
    border: 1px solid #8fdf9f;
    border-radius: var(--border-radius);
    padding: 12px 15px;
    color: #155724;
    display: none;
    margin-bottom: 15px;
}

/* =============================================
   CONTACT & REGISTRATION FORMS
   ============================================= */
.contact-form-container,
.registration-form-container {
    background: var(--white);
    padding: 30px;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
}

.contact-form-container h3,
.registration-form-container h3 {
    color: var(--navy);
    margin-bottom: 15px;
}

.contact-info {
    background: var(--navy);
    color: var(--white);
    padding: 30px;
    border-radius: var(--border-radius);
    height: 100%;
}

.contact-info h3 {
    color: var(--gold);
    margin-bottom: 15px;
}

.contact-info p {
    margin-bottom: 10px;
    opacity: 0.9;
}

.contact-info i {
    color: var(--gold);
    margin-right: 10px;
    width: 20px;
}

/* =============================================
   FOOTER STYLES
   ============================================= */
footer {
    background: var(--navy-dark);
    color: var(--white);
    padding: 40px 20px 20px;
    margin-top: 40px;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
}

.footer-section h4 {
    color: var(--gold);
    margin-bottom: 15px;
    font-size: 1.1rem;
}

.footer-section p,
.footer-section a {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    line-height: 1.8;
}

.footer-section a:hover {
    color: var(--gold);
}

.social-links {
    display: flex;
    gap: 12px;
}

.social-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    color: var(--white);
    transition: var(--transition);
}

.social-links a:hover {
    background: var(--gold);
    color: var(--navy-dark);
    transform: translateY(-3px);
}

.footer-bottom {
    text-align: center;
    padding-top: 20px;
    margin-top: 30px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.6);
}

.footer-bottom span {
    color: var(--gold);
}

/* =============================================
   RESPONSIVE DESIGN - @media queries
   ============================================= */

/* Tablet */
@media (max-width: 992px) {
    .grid-container {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .hero h2 {
        font-size: 2rem;
    }
    
    .header-container {
        padding: 10px 0;
    }
}

/* Mobile */
@media (max-width: 768px) {
    /* Navigation */
    .menu-toggle {
        display: flex;
    }
    
    .nav-menu {
        display: none;
        flex-direction: column;
        width: 100%;
        background: var(--navy-dark);
        padding: 15px 0;
        position: absolute;
        top: 100%;
        left: 0;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }
    
    .nav-menu.active {
        display: flex;
    }
    
    .nav-menu li {
        width: 100%;
        text-align: center;
    }
    
    .nav-menu li a {
        display: block;
        padding: 12px 20px;
        border-radius: 0;
    }
    
    .nav-menu li a:hover {
        background: rgba(201, 168, 76, 0.15);
    }
    
    /* Hero */
    .hero {
        padding: 40px 20px;
    }
    
    .hero h2 {
        font-size: 1.6rem;
    }
    
    /* Grid adjustments */
    .leaders-grid,
    .services-grid,
    .gallery-grid {
        grid-template-columns: 1fr 1fr;
    }
    
    /* Footer */
    .footer-container {
        grid-template-columns: 1fr 1fr;
    }
    
    /* Forms */
    .contact-form-container,
    .registration-form-container {
        padding: 20px;
    }
}

/* Small Mobile */
@media (max-width: 480px) {
    .logo h1 {
        font-size: 1.1rem;
    }
    
    .logo img {
        height: 40px;
        width: 40px;
    }
    
    .hero h2 {
        font-size: 1.3rem;
    }
    
    .hero p {
        font-size: 0.95rem;
    }
    
    .leaders-grid,
    .services-grid,
    .gallery-grid {
        grid-template-columns: 1fr;
    }
    
    .footer-container {
        grid-template-columns: 1fr;
    }
    
    .event-card {
        flex-direction: column;
        text-align: center;
    }
    
    .btn {
        padding: 10px 20px;
        font-size: 0.9rem;
        display: block;
        width: 100%;
    }
    
    .section-title {
        font-size: 1.4rem;
    }
}

/* =============================================
   UTILITY CLASSES
   ============================================= */
.text-center { text-align: center; }
.text-gold { color: var(--gold); }
.text-navy { color: var(--navy); }
.mt-20 { margin-top: 20px; }
.mb-20 { margin-bottom: 20px; }
.mb-30 { margin-bottom: 30px; }
.p-20 { padding: 20px; }

.loading {
    text-align: center;
    padding: 40px;
    color: var(--dark-gray);
}

.loading::after {
    content: '...';
    animation: dots 1.5s infinite;
}

@keyframes dots {
    0% { content: '.'; }
    33% { content: '..'; }
    66% { content: '...'; }
}

.error {
    color: #e53e3e;
    padding: 20px;
    text-align: center;
    background: #fee2e2;
    border-radius: var(--border-radius);
}

.no-data {
    text-align: center;
    padding: 40px;
    color: var(--dark-gray);
    background: var(--white);
    border-radius: var(--border-radius);
}

/* =============================================
   COUNTDOWN TIMER (Member 3 - Restuter Emmanuel Makidika)
   ============================================= */
.countdown {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.countdown-item {
    text-align: center;
    background: var(--navy);
    color: var(--white);
    padding: 15px 20px;
    border-radius: var(--border-radius);
    min-width: 70px;
}

.countdown-item span {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    color: var(--gold);
}

.countdown-item label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.8;
}

/* =============================================
   PRINT STYLES
   ============================================= */
@media print {
    header, footer, nav, .menu-toggle {
        display: none !important;
    }
    
    body {
        background: white;
        color: black;
    }
    
    .grid-container {
        display: block !important;
    }
    
    .hero {
        background: white !important;
        color: black !important;
        padding: 20px !important;
        border: 1px solid #ccc;
    }
    
    .announcement-card, .event-card, .leader-card, .service-card {
        box-shadow: none !important;
        border: 1px solid #ddd;
        break-inside: avoid;
    }
}
```

---

5. HTML PAGES

index.html (Home Page - Member 1: Edward Moshi Githu)

```html
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-page="index">
    <!-- =============================================
    HEADER - Member 1: Edward Moshi Githu
    ============================================= -->
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logo.png" alt="EASTCSO Logo">
                <div>
                    <h1>EAST<span>CSO</span></h1>
                    <span class="subtitle">Student Organization</span>
                </div>
            </div>
            
            <!-- Navigation - Member 2: Tusajigwe Bariko Mwakitope -->
            <nav>
                <button class="menu-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-menu">
                    <li><a href="index.html" class="active">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- =============================================
    MAIN CONTENT - GRID LAYOUT: 2fr 1fr
    ============================================= -->
    <main>
        <!-- Hero Section - Full Width -->
        <section class="hero full-width">
            <h2>Welcome to <span>EASTCSO</span></h2>
            <p>Eastern Africa Statistical Training Centre Student Organization - Empowering future statisticians and data scientists through excellence, leadership, and community.</p>
            <a href="about.html" class="btn btn-primary">Learn More</a>
        </section>

        <!-- Grid Container: 2fr 1fr -->
        <div class="grid-container">
            <!-- Main Content Area (2fr) -->
            <section class="main-content">
                <h2 class="section-title">Latest Announcements</h2>
                <div id="announcements-container">
                    <!-- Dynamic content loaded by JavaScript -->
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="announcements.html" class="btn btn-primary">View All Announcements</a>
                </div>
            </section>

            <!-- Sidebar (1fr) -->
            <aside class="sidebar">
                <h2 class="section-title">Upcoming Events</h2>
                <div id="upcoming-events">
                    <!-- Dynamic content loaded by JavaScript -->
                </div>
                <div style="margin-top: 15px; text-align: center;">
                    <a href="events.html" class="btn btn-secondary" style="background: var(--navy); color: white; display: inline-block;">View All Events</a>
                </div>

                <!-- Quick Links -->
                <div style="margin-top: 30px; background: var(--white); padding: 20px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                    <h3 style="color: var(--navy); margin-bottom: 15px;">Quick Links</h3>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 10px;"><a href="about.html" style="color: var(--navy);"><i class="fas fa-chevron-right" style="color: var(--gold);"></i> About EASTCSO</a></li>
                        <li style="margin-bottom: 10px;"><a href="leaders.html" style="color: var(--navy);"><i class="fas fa-chevron-right" style="color: var(--gold);"></i> Leadership Team</a></li>
                        <li style="margin-bottom: 10px;"><a href="services.html" style="color: var(--navy);"><i class="fas fa-chevron-right" style="color: var(--gold);"></i> Student Services</a></li>
                        <li style="margin-bottom: 10px;"><a href="gallery.html" style="color: var(--navy);"><i class="fas fa-chevron-right" style="color: var(--gold);"></i> Gallery</a></li>
                    </ul>
                </div>
            </aside>
        </div>
    </main>

    <!-- =============================================
    FOOTER - Member 2: Tusajigwe Bariko Mwakitope
    ============================================= -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>EASTCSO</h4>
                <p>Eastern Africa Statistical Training Centre Student Organization</p>
                <p style="margin-top: 10px; font-size: 0.85rem;">Empowering future statisticians through leadership, innovation, and community engagement.</p>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Contact Info</h4>
                <p><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> EASTC Campus, Dar es Salaam, Tanzania</p>
                <p><i class="fas fa-phone" style="color: var(--gold);"></i> +255 22 123 4567</p>
                <p><i class="fas fa-envelope" style="color: var(--gold);"></i> eastcso@eastc.ac.tz</p>
            </div>
            
            <div class="footer-section">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <p style="margin-top: 15px; font-size: 0.85rem;">
                    <i class="fas fa-clock" style="color: var(--gold);"></i> Office Hours: Mon-Fri 8:00 - 17:00
                </p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2026 <span>EASTCSO</span>. All rights reserved. | Designed with <i class="fas fa-heart" style="color: var(--gold);"></i> by EASTC Students</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="script.js"></script>
</body>
</html>
```

about.html (About Page - Member 4: Emanuel Alban Mkwindinga)

```html
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About EASTCSO - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-page="about">
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logo.png" alt="EASTCSO Logo">
                <div>
                    <h1>EAST<span>CSO</span></h1>
                    <span class="subtitle">Student Organization</span>
                </div>
            </div>
            <nav>
                <button class="menu-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-menu">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html" class="active">About</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1 class="section-title" style="font-size: 2.2rem;">About EASTCSO</h1>
        
        <div class="grid-container" style="grid-template-columns: 1fr; gap: 30px;">
            <!-- Mission & Vision -->
            <section style="background: var(--white); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div>
                        <h2 style="color: var(--navy);"><i class="fas fa-bullseye" style="color: var(--gold);"></i> Our Mission</h2>
                        <p style="color: var(--dark-gray); line-height: 1.8;">To empower students of the Eastern Africa Statistical Training Centre by fostering academic excellence, professional development, and community engagement through innovative programs and leadership opportunities.</p>
                    </div>
                    <div>
                        <h2 style="color: var(--navy);"><i class="fas fa-eye" style="color: var(--gold);"></i> Our Vision</h2>
                        <p style="color: var(--dark-gray); line-height: 1.8;">To be the leading student organization in East Africa, producing exceptional statisticians and data scientists who drive positive change in their communities and the region.</p>
                    </div>
                </div>
            </section>

            <!-- History -->
            <section style="background: var(--white); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                <h2 style="color: var(--navy);"><i class="fas fa-history" style="color: var(--gold);"></i> Our History</h2>
                <p style="color: var(--dark-gray); line-height: 1.8; margin-bottom: 15px;">EASTCSO (Eastern Africa Statistical Training Centre Student Organization) was established in 2015 as a student representative body at the Eastern Africa Statistical Training Centre. Since its inception, EASTCSO has been dedicated to representing student interests, organizing academic and social events, and fostering a vibrant campus community.</p>
                <p style="color: var(--dark-gray); line-height: 1.8;">Over the years, EASTCSO has grown to become a prominent student organization, recognized for its contributions to student welfare, academic excellence, and community outreach programs.</p>
            </section>

            <!-- Organizational Structure -->
            <section style="background: var(--white); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                <h2 style="color: var(--navy);"><i class="fas fa-sitemap" style="color: var(--gold);"></i> Organizational Structure</h2>
                <p style="color: var(--dark-gray); margin-bottom: 20px;">EASTCSO operates under the following leadership structure:</p>
                <ul style="list-style: none; display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <li style="background: var(--light-gray); padding: 15px; border-radius: var(--border-radius); border-left: 4px solid var(--gold);">
                        <strong style="color: var(--navy);">President</strong>
                        <p style="font-size: 0.9rem; color: var(--dark-gray);">Overall leadership and representation</p>
                    </li>
                    <li style="background: var(--light-gray); padding: 15px; border-radius: var(--border-radius); border-left: 4px solid var(--gold);">
                        <strong style="color: var(--navy);">Vice President</strong>
                        <p style="font-size: 0.9rem; color: var(--dark-gray);">Deputy leadership and coordination</p>
                    </li>
                    <li style="background: var(--light-gray); padding: 15px; border-radius: var(--border-radius); border-left: 4px solid var(--gold);">
                        <strong style="color: var(--navy);">Secretary General</strong>
                        <p style="font-size: 0.9rem; color: var(--dark-gray);">Administration and records management</p>
                    </li>
                    <li style="background: var(--light-gray); padding: 15px; border-radius: var(--border-radius); border-left: 4px solid var(--gold);">
                        <strong style="color: var(--navy);">Treasurer</strong>
                        <p style="font-size: 0.9rem; color: var(--dark-gray);">Financial management and budgeting</p>
                    </li>
                    <li style="background: var(--light-gray); padding: 15px; border-radius: var(--border-radius); border-left: 4px solid var(--gold);">
                        <strong style="color: var(--navy);">Academic Affairs</strong>
                        <p style="font-size: 0.9rem; color: var(--dark-gray);">Academic support and representation</p>
                    </li>
                    <li style="background: var(--light-gray); padding: 15px; border-radius: var(--border-radius); border-left: 4px solid var(--gold);">
                        <strong style="color: var(--navy);">Events &amp; Social</strong>
                        <p style="font-size: 0.9rem; color: var(--dark-gray);">Event planning and social activities</p>
                    </li>
                    <li style="background: var(--light-gray); padding: 15px; border-radius: var(--border-radius); border-left: 4px solid var(--gold);">
                        <strong style="color: var(--navy);">Public Relations</strong>
                        <p style="font-size: 0.9rem; color: var(--dark-gray);">Communications and media relations</p>
                    </li>
                    <li style="background: var(--light-gray); padding: 15px; border-radius: var(--border-radius); border-left: 4px solid var(--gold);">
                        <strong style="color: var(--navy);">Welfare</strong>
                        <p style="font-size: 0.9rem; color: var(--dark-gray);">Student welfare and support services</p>
                    </li>
                </ul>
            </section>

            <!-- Values -->
            <section style="background: var(--white); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                <h2 style="color: var(--navy);"><i class="fas fa-gem" style="color: var(--gold);"></i> Core Values</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-top: 15px;">
                    <div style="text-align: center; padding: 20px; background: var(--light-gray); border-radius: var(--border-radius);">
                        <i class="fas fa-star" style="color: var(--gold); font-size: 2rem; margin-bottom: 10px;"></i>
                        <h4 style="color: var(--navy);">Excellence</h4>
                        <p style="font-size: 0.85rem; color: var(--dark-gray);">Striving for the highest standards in all endeavors</p>
                    </div>
                    <div style="text-align: center; padding: 20px; background: var(--light-gray); border-radius: var(--border-radius);">
                        <i class="fas fa-handshake" style="color: var(--gold); font-size: 2rem; margin-bottom: 10px;"></i>
                        <h4 style="color: var(--navy);">Integrity</h4>
                        <p style="font-size: 0.85rem; color: var(--dark-gray);">Acting with honesty, transparency, and accountability</p>
                    </div>
                    <div style="text-align: center; padding: 20px; background: var(--light-gray); border-radius: var(--border-radius);">
                        <i class="fas fa-users" style="color: var(--gold); font-size: 2rem; margin-bottom: 10px;"></i>
                        <h4 style="color: var(--navy);">Community</h4>
                        <p style="font-size: 0.85rem; color: var(--dark-gray);">Fostering a supportive and inclusive environment</p>
                    </div>
                    <div style="text-align: center; padding: 20px; background: var(--light-gray); border-radius: var(--border-radius);">
                        <i class="fas fa-lightbulb" style="color: var(--gold); font-size: 2rem; margin-bottom: 10px;"></i>
                        <h4 style="color: var(--navy);">Innovation</h4>
                        <p style="font-size: 0.85rem; color: var(--dark-gray);">Embracing creativity and new ideas</p>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>EASTCSO</h4>
                <p>Eastern Africa Statistical Training Centre Student Organization</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact Info</h4>
                <p><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> EASTC Campus, Dar es Salaam, Tanzania</p>
                <p><i class="fas fa-phone" style="color: var(--gold);"></i> +255 22 123 4567</p>
                <p><i class="fas fa-envelope" style="color: var(--gold);"></i> eastcso@eastc.ac.tz</p>
            </div>
            <div class="footer-section">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 <span>EASTCSO</span>. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
```

leaders.html (Leaders Page - Member 4: Emanuel Alban Mkwindinga)

```html
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Leaders - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-page="leaders">
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logo.png" alt="EASTCSO Logo">
                <div>
                    <h1>EAST<span>CSO</span></h1>
                    <span class="subtitle">Student Organization</span>
                </div>
            </div>
            <nav>
                <button class="menu-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-menu">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="leaders.html" class="active">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1 class="section-title" style="font-size: 2.2rem;">Our Leadership Team</h1>
        <p class="section-subtitle">Meet the dedicated leaders of EASTCSO who work tirelessly to represent and serve the student community.</p>
        
        <div id="leaders-container" class="leaders-grid">
            <!-- Dynamic content loaded by JavaScript -->
        </div>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>EASTCSO</h4>
                <p>Eastern Africa Statistical Training Centre Student Organization</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact Info</h4>
                <p><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> EASTC Campus, Dar es Salaam, Tanzania</p>
                <p><i class="fas fa-phone" style="color: var(--gold);"></i> +255 22 123 4567</p>
                <p><i class="fas fa-envelope" style="color: var(--gold);"></i> eastcso@eastc.ac.tz</p>
            </div>
            <div class="footer-section">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 <span>EASTCSO</span>. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
```

events.html (Events Page - Member 3: Restuter Emmanuel Makidika)

```html
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Events - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-page="events">
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logo.png" alt="EASTCSO Logo">
                <div>
                    <h1>EAST<span>CSO</span></h1>
                    <span class="subtitle">Student Organization</span>
                </div>
            </div>
            <nav>
                <button class="menu-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-menu">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html" class="active">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1 class="section-title" style="font-size: 2.2rem;">Events &amp; Activities</h1>
        <p class="section-subtitle">Stay updated with all EASTCSO events, workshops, and activities throughout the year.</p>

        <!-- Countdown Timer for Next Major Event -->
        <div style="background: var(--white); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow); margin-bottom: 30px; text-align: center;">
            <h3 style="color: var(--navy);">Countdown to EASTCSO Annual General Meeting 2026</h3>
            <p style="color: var(--dark-gray); margin-bottom: 15px;">The biggest event of the year is coming! Join us on July 15, 2026.</p>
            <div id="countdown-timer">
                <!-- Countdown rendered by JavaScript -->
            </div>
        </div>

        <!-- Events List -->
        <div id="all-events">
            <!-- Dynamic content loaded by JavaScript -->
        </div>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>EASTCSO</h4>
                <p>Eastern Africa Statistical Training Centre Student Organization</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact Info</h4>
                <p><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> EASTC Campus, Dar es Salaam, Tanzania</p>
                <p><i class="fas fa-phone" style="color: var(--gold);"></i> +255 22 123 4567</p>
                <p><i class="fas fa-envelope" style="color: var(--gold);"></i> eastcso@eastc.ac.tz</p>
            </div>
            <div class="footer-section">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 <span>EASTCSO</span>. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        // Countdown timer for the next major event
        document.addEventListener('DOMContentLoaded', function() {
            // Set target date to July 15, 2026
            startCountdown('2026-07-15T09:00:00', 'countdown-timer');
        });
    </script>
</body>
</html>
```

announcements.html (Announcements Page - Member 3: Restuter Emmanuel Makidika)

```html
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Announcements - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-page="announcements">
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logo.png" alt="EASTCSO Logo">
                <div>
                    <h1>EAST<span>CSO</span></h1>
                    <span class="subtitle">Student Organization</span>
                </div>
            </div>
            <nav>
                <button class="menu-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-menu">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1 class="section-title" style="font-size: 2.2rem;">Announcements</h1>
        <p class="section-subtitle">Stay informed with the latest news and updates from EASTCSO.</p>

        <div id="announcements-container">
            <!-- Dynamic content loaded by JavaScript -->
        </div>

        <!-- Add Announcement Form (CRUD - Member 5: Ibrahimu Shaibu Atengwike) -->
        <section style="margin-top: 40px; background: var(--white); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
            <h2 style="color: var(--navy);"><i class="fas fa-plus-circle" style="color: var(--gold);"></i> Add New Announcement</h2>
            <p style="color: var(--dark-gray); margin-bottom: 15px;">Admins can add new announcements to keep students informed.</p>
            
            <form id="add-announcement-form">
                <div class="form-group">
                    <label for="title">Title <span class="required">*</span></label>
                    <input type="text" id="title" name="title" placeholder="Enter announcement title" required>
                </div>
                
                <div class="form-group">
                    <label for="content">Content <span class="required">*</span></label>
                    <textarea id="content" name="content" placeholder="Enter announcement details" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="expiry_date">Expiry Date</label>
                    <input type="date" id="expiry_date" name="expiry_date">
                </div>
                
                <button type="submit" class="btn btn-primary">Add Announcement</button>
            </form>
        </section>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>EASTCSO</h4>
                <p>Eastern Africa Statistical Training Centre Student Organization</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact Info</h4>
                <p><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> EASTC Campus, Dar es Salaam, Tanzania</p>
                <p><i class="fas fa-phone" style="color: var(--gold);"></i> +255 22 123 4567</p>
                <p><i class="fas fa-envelope" style="color: var(--gold);"></i> eastcso@eastc.ac.tz</p>
            </div>
            <div class="footer-section">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 <span>EASTCSO</span>. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
```

gallery.html (Gallery Page - Member 7: Salma Maulidi Saidi)

```html
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Gallery - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-page="gallery">
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logo.png" alt="EASTCSO Logo">
                <div>
                    <h1>EAST<span>CSO</span></h1>
                    <span class="subtitle">Student Organization</span>
                </div>
            </div>
            <nav>
                <button class="menu-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-menu">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1 class="section-title" style="font-size: 2.2rem;">Gallery</h1>
        <p class="section-subtitle">Browse through photos and memories from EASTCSO events, activities, and campus life.</p>

        <div id="gallery-container" class="gallery-grid">
            <!-- Dynamic content loaded by JavaScript -->
        </div>

        <!-- Lightbox -->
        <div id="lightbox" class="lightbox" onclick="closeLightbox()">
            <div class="lightbox-content" onclick="event.stopPropagation();">
                <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
                <img id="lightbox-image" src="" alt="Gallery Image">
                <p id="lightbox-title" class="lightbox-title"></p>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>EASTCSO</h4>
                <p>Eastern Africa Statistical Training Centre Student Organization</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact Info</h4>
                <p><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> EASTC Campus, Dar es Salaam, Tanzania</p>
                <p><i class="fas fa-phone" style="color: var(--gold);"></i> +255 22 123 4567</p>
                <p><i class="fas fa-envelope" style="color: var(--gold);"></i> eastcso@eastc.ac.tz</p>
            </div>
            <div class="footer-section">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 <span>EASTCSO</span>. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
```

services.html (Services Page - Member 4: Emanuel Alban Mkwindinga)

```html
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Services - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-page="services">
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logo.png" alt="EASTCSO Logo">
                <div>
                    <h1>EAST<span>CSO</span></h1>
                    <span class="subtitle">Student Organization</span>
                </div>
            </div>
            <nav>
                <button class="menu-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-menu">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html" class="active">Services</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1 class="section-title" style="font-size: 2.2rem;">Student Services</h1>
        <p class="section-subtitle">Discover the range of services and support available to EASTC students through EASTCSO.</p>

        <div id="services-container" class="services-grid">
            <!-- Dynamic content loaded by JavaScript -->
        </div>

        <!-- Additional Information -->
        <section style="margin-top: 40px; background: var(--white); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
            <h2 style="color: var(--navy);"><i class="fas fa-info-circle" style="color: var(--gold);"></i> How to Access Services</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin-top: 15px;">
                <div style="padding: 15px; background: var(--light-gray); border-radius: var(--border-radius);">
                    <i class="fas fa-user-circle" style="color: var(--gold); font-size: 1.5rem;"></i>
                    <h4 style="color: var(--navy);">Visit the EASTCSO Office</h4>
                    <p style="font-size: 0.9rem; color: var(--dark-gray);">Located at the EASTC Student Affairs Building, Room 102</p>
                </div>
                <div style="padding: 15px; background: var(--light-gray); border-radius: var(--border-radius);">
                    <i class="fas fa-envelope" style="color: var(--gold); font-size: 1.5rem;"></i>
                    <h4 style="color: var(--navy);">Email Us</h4>
                    <p style="font-size: 0.9rem; color: var(--dark-gray);">Send your inquiries to eastcso@eastc.ac.tz</p>
                </div>
                <div style="padding: 15px; background: var(--light-gray); border-radius: var(--border-radius);">
                    <i class="fas fa-phone" style="color: var(--gold); font-size: 1.5rem;"></i>
                    <h4 style="color: var(--navy);">Call Us</h4>
                    <p style="font-size: 0.9rem; color: var(--dark-gray);">Reach us during office hours at +255 22 123 4567</p>
                </div>
                <div style="padding: 15px; background: var(--light-gray); border-radius: var(--border-radius);">
                    <i class="fas fa-calendar-check" style="color: var(--gold); font-size: 1.5rem;"></i>
                    <h4 style="color: var(--navy);">Book an Appointment</h4>
                    <p style="font-size: 0.9rem; color: var(--dark-gray);">Schedule a consultation through our office</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>EASTCSO</h4>
                <p>Eastern Africa Statistical Training Centre Student Organization</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact Info</h4>
                <p><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> EASTC Campus, Dar es Salaam, Tanzania</p>
                <p><i class="fas fa-phone" style="color: var(--gold);"></i> +255 22 123 4567</p>
                <p><i class="fas fa-envelope" style="color: var(--gold);"></i> eastcso@eastc.ac.tz</p>
            </div>
            <div class="footer-section">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 <span>EASTCSO</span>. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
```

contact.html (Contact Page - Member 6: Daud Mustafa Daud)

```html
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact EASTCSO - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-page="contact">
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logo.png" alt="EASTCSO Logo">
                <div>
                    <h1>EAST<span>CSO</span></h1>
                    <span class="subtitle">Student Organization</span>
                </div>
            </div>
            <nav>
                <button class="menu-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-menu">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="contact.html" class="active">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1 class="section-title" style="font-size: 2.2rem;">Contact Us</h1>
        <p class="section-subtitle">Get in touch with EASTCSO. We're here to help and answer your questions.</p>

        <div class="grid-container" style="grid-template-columns: 1fr 1fr;">
            <!-- Contact Form -->
            <div class="contact-form-container">
                <h3><i class="fas fa-envelope" style="color: var(--gold);"></i> Send Us a Message</h3>
                <p style="color: var(--dark-gray); margin-bottom: 15px;">Fill out the form below and we'll get back to you as soon as possible.</p>
                
                <div class="form-errors"></div>
                <div class="form-success">Your message has been sent successfully!</div>
                
                <form id="contact-form">
                    <div class="form-group">
                        <label for="full_name">Full Name <span class="required">*</span></label>
                        <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required>
                        <span class="form-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                        <span class="form-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject <span class="required">*</span></label>
                        <input type="text" id="subject" name="subject" placeholder="Enter message subject" required>
                        <span class="form-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message <span class="required">*</span></label>
                        <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>
                        <span class="form-error"></span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="contact-info">
                <h3><i class="fas fa-address-card"></i> Get in Touch</h3>
                <p>We'd love to hear from you! Here's how you can reach us:</p>
                
                <div style="margin: 25px 0;">
                    <p><i class="fas fa-map-marker-alt"></i> <strong>Office Location:</strong><br>
                    EASTC Student Affairs Building, Room 102<br>
                    Dar es Salaam, Tanzania</p>
                    
                    <p><i class="fas fa-phone"></i> <strong>Phone:</strong><br>
                    +255 22 123 4567</p>
                    
                    <p><i class="fas fa-envelope"></i> <strong>Email:</strong><br>
                    eastcso@eastc.ac.tz</p>
                    
                    <p><i class="fas fa-clock"></i> <strong>Office Hours:</strong><br>
                    Monday - Friday: 8:00 AM - 5:00 PM<br>
                    Saturday: 9:00 AM - 1:00 PM</p>
                </div>

                <h4 style="color: var(--gold); margin-bottom: 10px;">Follow Us</h4>
                <div style="display: flex; gap: 15px;">
                    <a href="#" style="color: var(--white); font-size: 1.5rem; transition: var(--transition);"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" style="color: var(--white); font-size: 1.5rem; transition: var(--transition);"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="color: var(--white); font-size: 1.5rem; transition: var(--transition);"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color: var(--white); font-size: 1.5rem; transition: var(--transition);"><i class="fab fa-youtube"></i></a>
                    <a href="#" style="color: var(--white); font-size: 1.5rem; transition: var(--transition);"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

        <!-- Event Registration Form -->
        <section style="margin-top: 40px; background: var(--white); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
            <h2 style="color: var(--navy);"><i class="fas fa-user-plus" style="color: var(--gold);"></i> Event Registration</h2>
            <p style="color: var(--dark-gray); margin-bottom: 15px;">Register for upcoming EASTCSO events and activities.</p>
            
            <form id="registration-form" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="reg_full_name">Full Name <span class="required">*</span></label>
                    <input type="text" id="reg_full_name" name="full_name" placeholder="Enter your full name" required>
                    <span class="form-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="reg_email">Email Address <span class="required">*</span></label>
                    <input type="email" id="reg_email" name="email" placeholder="Enter your email" required>
                    <span class="form-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="reg_phone">Phone Number</label>
                    <input type="tel" id="reg_phone" name="phone" placeholder="Enter your phone number">
                    <span class="form-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="reg_registration_no">Registration Number</label>
                    <input type="text" id="reg_registration_no" name="registration_no" placeholder="EASTC/BDTS/XX/XXXXX">
                </div>
                
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="reg_event_id">Select Event <span class="required">*</span></label>
                    <select id="reg_event_id" name="event_id" required>
                        <option value="">-- Select an event --</option>
                        <option value="1">EASTCSO Annual General Meeting 2026</option>
                        <option value="2">Statistical Research Symposium</option>
                        <option value="3">Career Development Workshop</option>
                        <option value="4">EASTCSO Sports Week 2026</option>
                    </select>
                </div>
                
                <div style="grid-column: 1 / -1;">
                    <button type="submit" class="btn btn-primary">Register Now</button>
                </div>
            </form>
        </section>

        <!-- Google Maps Embed -->
        <section style="margin-top: 40px; background: var(--white); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
            <h2 style="color: var(--navy);"><i class="fas fa-map" style="color: var(--gold);"></i> Find Us</h2>
            <div style="border-radius: var(--border-radius); overflow: hidden; margin-top: 15px;">
                <!-- Replace with actual Google Maps embed -->
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.5!2d39.25!3d-6.8!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNDgnMDAuMCJTIDM5wrAxNScwMC4wIkU!5e0!3m2!1sen!2stz!4v1234567890" 
                    width="100%" 
                    height="350" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>EASTCSO</h4>
                <p>Eastern Africa Statistical Training Centre Student Organization</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="leaders.html">Leaders</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact Info</h4>
                <p><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> EASTC Campus, Dar es Salaam, Tanzania</p>
                <p><i class="fas fa-phone" style="color: var(--gold);"></i> +255 22 123 4567</p>
                <p><i class="fas fa-envelope" style="color: var(--gold);"></i> eastcso@eastc.ac.tz</p>
            </div>
            <div class="footer-section">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 <span>EASTCSO</span>. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
```

---

6. SETUP INSTRUCTIONS

Prerequisites

1. XAMPP or WAMP installed on your computer
2. MySQL service running
3. Apache service running

Setup Steps

1. Copy the project folder to your web server's document root:
   · For XAMPP: C:\xampp\htdocs\eastcso-portal\
   · For WAMP: C:\wamp64\www\eastcso-portal\
2. Import the database:
   · Open phpMyAdmin (http://localhost/phpmyadmin)
   · Click on "New" to create a database named eastcso_portal
   · Click on the "Import" tab
   · Select the sql/database.sql file
   · Click "Go" to import
3. Update database configuration in php/config.php:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', ''); // Your MySQL password if set
   define('DB_NAME', 'eastcso_portal');
   ```
4. Create images folder and add placeholder images:
   · Create images/ directory in the project root
   · Add placeholder images: logo.png, default-avatar.png, campus1.jpg, etc.
5. Access the website:
   · Open your browser
   · Go to http://localhost/eastcso-portal/

---

7. MEMBER CONTRIBUTIONS SUMMARY

No Member Registration No Role Files Contributed
1 Edward Moshi Githu EASTC/BDTS/26/04767 Project Manager + HTML Structure index.html, HTML structure all pages
2 Tusajigwe Bariko Mwakitope EASTC/BDTS/26/04103 CSS Designer style.css, Navigation, Responsive Design
3 Restuter Emmanuel Makidika EASTC/BDTS/26/04731 Events & Announcements events.html, announcements.html, Countdown timer
4 Emanuel Alban Mkwindinga EASTC/BDTS/26/04088 Content Developer about.html, leaders.html, services.html
5 Ibrahimu Shaibu Atengwike EASTC/BDTS/26/04166 JavaScript, PHP, CRUD script.js (CRUD), php/*.php files
6 Daud Mustafa Daud EASTC/BDTS/26/04206 Forms & Contact contact.html, Form validation, Registration form
7 Salma Maulidi Saidi EASTC/BDTS/26/04375 Media & Gallery gallery.html, Lightbox, Gallery functions
8 Salama Athumani Salimba EASTC/BDTS/26/04762 Testing & Documentation Testing, Debugging, Documentation
9 Charles Robert EASTC/BDTS/26/04247 Deployment & Presentation Deployment, Hosting, Presentation slides
10 Muhsin Haji Said EASTC/BDTS/26/03822 Database Designer sql/database.sql, ERD, Database schema

---

This complete system includes all the functionality described in the PDF assignment, with proper separation of concerns and clean code organization.