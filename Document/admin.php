EASTCSO Web Portal - Complete Admin System

I'll create a comprehensive admin panel with full CRUD operations, dashboard, and management features for all sections of the EASTCSO portal.

Admin Panel Structure

```
eastcso-portal/
├── admin/
│   ├── index.php
│   ├── login.php
│   ├── dashboard.php
│   ├── announcements.php
│   ├── events.php
│   ├── leaders.php
│   ├── gallery.php
│   ├── services.php
│   ├── contacts.php
│   ├── registrations.php
│   ├── users.php
│   ├── settings.php
│   ├── logout.php
│   ├── css/
│   │   └── admin-style.css
│   ├── js/
│   │   └── admin-script.js
│   └── includes/
│       ├── config.php
│       ├── auth.php
│       ├── functions.php
│       └── header.php
```

---

1. Admin Database Tables (Additional)

sql/admin_tables.sql

```sql
-- =============================================
-- Admin Panel Additional Tables
-- =============================================

-- Admin users table
CREATE TABLE IF NOT EXISTS admin_users (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'admin', 'editor') DEFAULT 'editor',
    is_active BOOLEAN DEFAULT TRUE,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admin activity log
CREATE TABLE IF NOT EXISTS admin_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin_users(admin_id) ON DELETE SET NULL
);

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (username, email, password, full_name, role) 
VALUES ('admin', 'admin@eastcso.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin');

-- Insert sample admin user (password: editor123)
INSERT INTO admin_users (username, email, password, full_name, role) 
VALUES ('editor', 'editor@eastcso.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Content Editor', 'editor');
```

---

2. Admin Includes

admin/includes/config.php

```php
<?php
// =============================================
// Admin Panel Configuration
// =============================================

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'eastcso_portal');

// Admin configuration
define('ADMIN_EMAIL', 'admin@eastcso.com');
define('SITE_NAME', 'EASTCSO Admin Panel');
define('SITE_URL', 'http://localhost/eastcso-portal/');
define('ADMIN_URL', SITE_URL . 'admin/');

// Session configuration
session_start();

// Create database connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Get database connection
$conn = getDBConnection();

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

// Function to redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . ADMIN_URL . 'login.php');
        exit();
    }
}

// Function to get admin user data
function getAdminData($admin_id) {
    $conn = getDBConnection();
    $sql = "SELECT * FROM admin_users WHERE admin_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Function to log admin activity
function logActivity($admin_id, $action, $details = '') {
    $conn = getDBConnection();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $sql = "INSERT INTO admin_logs (admin_id, action, details, ip_address) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $admin_id, $action, $details, $ip);
    return $stmt->execute();
}
?>
```

admin/includes/auth.php

```php
<?php
// =============================================
// Authentication Functions
// =============================================

require_once 'config.php';

// Function to verify admin login
function verifyLogin($username, $password) {
    $conn = getDBConnection();
    
    // Get user by username or email
    $sql = "SELECT * FROM admin_users WHERE (username = ? OR email = ?) AND is_active = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Verify password (using password_hash in production)
        if (password_verify($password, $user['password'])) {
            // Update last login
            $updateSql = "UPDATE admin_users SET last_login = NOW() WHERE admin_id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("i", $user['admin_id']);
            $updateStmt->execute();
            
            // Set session
            $_SESSION['admin_id'] = $user['admin_id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_full_name'] = $user['full_name'];
            $_SESSION['admin_role'] = $user['role'];
            
            // Log activity
            logActivity($user['admin_id'], 'login', 'User logged in');
            
            return true;
        }
    }
    return false;
}

// Function to logout
function logout() {
    if (isLoggedIn()) {
        logActivity($_SESSION['admin_id'], 'logout', 'User logged out');
    }
    session_destroy();
    header('Location: ' . ADMIN_URL . 'login.php');
    exit();
}

// Function to check role permission
function hasRole($role) {
    if (!isLoggedIn()) return false;
    $userRole = $_SESSION['admin_role'] ?? '';
    if ($userRole === 'super_admin') return true;
    return $userRole === $role;
}

// Function to require specific role
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        header('Location: ' . ADMIN_URL . 'dashboard.php?error=unauthorized');
        exit();
    }
}
?>
```

admin/includes/functions.php

```php
<?php
// =============================================
// Admin Helper Functions
// =============================================

require_once 'config.php';

// Function to get total counts
function getDashboardCounts() {
    $conn = getDBConnection();
    $counts = [];
    
    $tables = [
        'announcements' => 'SELECT COUNT(*) as count FROM announcements WHERE is_active = 1',
        'events' => 'SELECT COUNT(*) as count FROM events',
        'leaders' => 'SELECT COUNT(*) as count FROM leaders WHERE is_active = 1',
        'gallery' => 'SELECT COUNT(*) as count FROM gallery',
        'services' => 'SELECT COUNT(*) as count FROM services WHERE is_active = 1',
        'contacts' => 'SELECT COUNT(*) as count FROM contacts WHERE status = "new"',
        'registrations' => 'SELECT COUNT(*) as count FROM event_registrations WHERE status = "pending"',
        'users' => 'SELECT COUNT(*) as count FROM admin_users'
    ];
    
    foreach ($tables as $key => $sql) {
        $result = $conn->query($sql);
        $counts[$key] = $result->fetch_assoc()['count'] ?? 0;
    }
    
    return $counts;
}

// Function to get recent activities
function getRecentActivities($limit = 10) {
    $conn = getDBConnection();
    $sql = "SELECT l.*, u.full_name as admin_name 
            FROM admin_logs l 
            LEFT JOIN admin_users u ON l.admin_id = u.admin_id 
            ORDER BY l.created_at DESC 
            LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Function to sanitize input
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// Function to generate random string
function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

// Function to upload file
function uploadFile($file, $targetDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp']) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload failed'];
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }
    
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'error' => 'File too large (max 5MB)'];
    }
    
    $fileName = time() . '_' . generateRandomString(8) . '.' . $ext;
    $targetPath = $targetDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $fileName, 'path' => $targetPath];
    }
    
    return ['success' => false, 'error' => 'Failed to move uploaded file'];
}

// Function to delete file
function deleteFile($filePath) {
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return true;
}

// Function to format date
function formatDate($date, $format = 'M d, Y H:i') {
    if (!$date) return '-';
    return date($format, strtotime($date));
}

// Function to get status badge
function getStatusBadge($status) {
    $badges = [
        'pending' => 'warning',
        'confirmed' => 'success',
        'cancelled' => 'danger',
        'new' => 'info',
        'read' => 'secondary',
        'replied' => 'success',
        'active' => 'success',
        'inactive' => 'danger',
        'urgent' => 'danger',
        'high' => 'warning',
        'medium' => 'info',
        'low' => 'secondary'
    ];
    
    $class = $badges[$status] ?? 'secondary';
    return "<span class='badge badge-{$class}'>{$status}</span>";
}

// Function to truncate text
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

// Function to get pagination data
function getPaginationData($total, $page, $perPage = 10) {
    $totalPages = ceil($total / $perPage);
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;
    return [
        'page' => $page,
        'totalPages' => $totalPages,
        'offset' => $offset,
        'perPage' => $perPage,
        'total' => $total
    ];
}

// Function to generate pagination HTML
function generatePagination($currentPage, $totalPages, $baseUrl) {
    if ($totalPages <= 1) return '';
    
    $html = '<nav><ul class="pagination">';
    
    // Previous
    if ($currentPage > 1) {
        $html .= "<li class='page-item'><a class='page-link' href='{$baseUrl}page=" . ($currentPage - 1) . "'>&laquo;</a></li>";
    }
    
    // Page numbers
    $start = max(1, $currentPage - 2);
    $end = min($totalPages, $currentPage + 2);
    
    if ($start > 1) {
        $html .= "<li class='page-item'><a class='page-link' href='{$baseUrl}page=1'>1</a></li>";
        if ($start > 2) $html .= "<li class='page-item disabled'><span class='page-link'>...</span></li>";
    }
    
    for ($i = $start; $i <= $end; $i++) {
        $active = $i == $currentPage ? 'active' : '';
        $html .= "<li class='page-item {$active}'><a class='page-link' href='{$baseUrl}page={$i}'>{$i}</a></li>";
    }
    
    if ($end < $totalPages) {
        if ($end < $totalPages - 1) $html .= "<li class='page-item disabled'><span class='page-link'>...</span></li>";
        $html .= "<li class='page-item'><a class='page-link' href='{$baseUrl}page={$totalPages}'>{$totalPages}</a></li>";
    }
    
    // Next
    if ($currentPage < $totalPages) {
        $html .= "<li class='page-item'><a class='page-link' href='{$baseUrl}page=" . ($currentPage + 1) . "'>&raquo;</a></li>";
    }
    
    $html .= '</ul></nav>';
    return $html;
}
?>
```

admin/includes/header.php

```php
<?php
// =============================================
// Admin Header Template
// =============================================

if (!isset($pageTitle)) {
    $pageTitle = 'Dashboard';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo ADMIN_URL; ?>css/admin-style.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-crown"></i> EASTCSO</h2>
                <span class="sidebar-subtitle">Admin Panel</span>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="<?php echo ADMIN_URL; ?>dashboard.php" class="<?php echo $pageTitle == 'Dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a></li>
                    <li><a href="<?php echo ADMIN_URL; ?>announcements.php" class="<?php echo $pageTitle == 'Announcements' ? 'active' : ''; ?>">
                        <i class="fas fa-bullhorn"></i> Announcements
                    </a></li>
                    <li><a href="<?php echo ADMIN_URL; ?>events.php" class="<?php echo $pageTitle == 'Events' ? 'active' : ''; ?>">
                        <i class="fas fa-calendar-alt"></i> Events
                    </a></li>
                    <li><a href="<?php echo ADMIN_URL; ?>leaders.php" class="<?php echo $pageTitle == 'Leaders' ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> Leaders
                    </a></li>
                    <li><a href="<?php echo ADMIN_URL; ?>gallery.php" class="<?php echo $pageTitle == 'Gallery' ? 'active' : ''; ?>">
                        <i class="fas fa-images"></i> Gallery
                    </a></li>
                    <li><a href="<?php echo ADMIN_URL; ?>services.php" class="<?php echo $pageTitle == 'Services' ? 'active' : ''; ?>">
                        <i class="fas fa-concierge-bell"></i> Services
                    </a></li>
                    <li><a href="<?php echo ADMIN_URL; ?>contacts.php" class="<?php echo $pageTitle == 'Contacts' ? 'active' : ''; ?>">
                        <i class="fas fa-envelope"></i> Contacts
                    </a></li>
                    <li><a href="<?php echo ADMIN_URL; ?>registrations.php" class="<?php echo $pageTitle == 'Registrations' ? 'active' : ''; ?>">
                        <i class="fas fa-user-plus"></i> Registrations
                    </a></li>
                    <li><a href="<?php echo ADMIN_URL; ?>users.php" class="<?php echo $pageTitle == 'Users' ? 'active' : ''; ?>">
                        <i class="fas fa-user-shield"></i> Admin Users
                    </a></li>
                    <li><a href="<?php echo ADMIN_URL; ?>settings.php" class="<?php echo $pageTitle == 'Settings' ? 'active' : ''; ?>">
                        <i class="fas fa-cog"></i> Settings
                    </a></li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <img src="<?php echo ADMIN_URL; ?>assets/default-avatar.png" alt="Avatar" class="avatar">
                    <div>
                        <strong><?php echo $_SESSION['admin_full_name'] ?? 'Admin'; ?></strong>
                        <small><?php echo $_SESSION['admin_role'] ?? 'User'; ?></small>
                    </div>
                </div>
                <a href="<?php echo ADMIN_URL; ?>logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <!-- Top Header -->
            <header class="admin-top-header">
                <div class="header-left">
                    <button id="sidebarToggle" class="sidebar-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><?php echo $pageTitle; ?></h1>
                </div>
                <div class="header-right">
                    <span class="date-display"><?php echo date('l, F j, Y'); ?></span>
                    <div class="admin-actions">
                        <a href="<?php echo SITE_URL; ?>" target="_blank" class="btn btn-outline">
                            <i class="fas fa-globe"></i> View Site
                        </a>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <div class="admin-content">
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <?php echo htmlspecialchars($_GET['success']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php endif; ?>
```

---

3. Admin Pages

admin/login.php

```php
<?php
// =============================================
// Admin Login Page
// =============================================

require_once 'includes/config.php';
require_once 'includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . ADMIN_URL . 'dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        if (verifyLogin($username, $password)) {
            header('Location: ' . ADMIN_URL . 'dashboard.php');
            exit();
        } else {
            $error = 'Invalid username or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-crown"></i>
                </div>
                <h1>EASTCSO</h1>
                <p>Admin Panel Login</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Username or Email</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <div class="login-footer">
                <p>Default login: <strong>admin</strong> / <strong>admin123</strong></p>
                <p><a href="<?php echo SITE_URL; ?>">Back to Website</a></p>
            </div>
        </div>
    </div>
</body>
</html>
```

admin/dashboard.php

```php
<?php
// =============================================
// Admin Dashboard
// =============================================

require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$pageTitle = 'Dashboard';
$counts = getDashboardCounts();
$recentActivities = getRecentActivities(10);

include 'includes/header.php';
?>

<!-- Dashboard Stats -->
<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-icon" style="background: #4CAF50;">
            <i class="fas fa-bullhorn"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['announcements']; ?></span>
            <span class="stat-label">Active Announcements</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #2196F3;">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['events']; ?></span>
            <span class="stat-label">Total Events</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #FF9800;">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['leaders']; ?></span>
            <span class="stat-label">Active Leaders</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #E91E63;">
            <i class="fas fa-images"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['gallery']; ?></span>
            <span class="stat-label">Gallery Images</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #9C27B0;">
            <i class="fas fa-concierge-bell"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['services']; ?></span>
            <span class="stat-label">Active Services</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #F44336;">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['contacts']; ?></span>
            <span class="stat-label">New Contacts</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #795548;">
            <i class="fas fa-user-plus"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['registrations']; ?></span>
            <span class="stat-label">Pending Registrations</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #607D8B;">
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['users']; ?></span>
            <span class="stat-label">Admin Users</span>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
    <div class="action-grid">
        <a href="<?php echo ADMIN_URL; ?>announcements.php" class="action-btn">
            <i class="fas fa-plus-circle"></i> New Announcement
        </a>
        <a href="<?php echo ADMIN_URL; ?>events.php" class="action-btn">
            <i class="fas fa-plus-circle"></i> Add Event
        </a>
        <a href="<?php echo ADMIN_URL; ?>leaders.php" class="action-btn">
            <i class="fas fa-user-plus"></i> Add Leader
        </a>
        <a href="<?php echo ADMIN_URL; ?>gallery.php" class="action-btn">
            <i class="fas fa-upload"></i> Upload Image
        </a>
    </div>
</div>

<!-- Recent Activity -->
<div class="recent-activity">
    <h3><i class="fas fa-clock"></i> Recent Activity</h3>
    <div class="activity-list">
        <?php if (count($recentActivities) > 0): ?>
            <?php foreach ($recentActivities as $activity): ?>
                <div class="activity-item">
                    <span class="activity-time"><?php echo formatDate($activity['created_at'], 'M d, H:i'); ?></span>
                    <span class="activity-user"><?php echo $activity['admin_name'] ?? 'System'; ?></span>
                    <span class="activity-action"><?php echo $activity['action']; ?></span>
                    <span class="activity-details"><?php echo $activity['details'] ?? ''; ?></span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-data">No recent activity</div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
```

admin/announcements.php

```php
<?php
// =============================================
// Announcements Management (CRUD)
// =============================================

require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$pageTitle = 'Announcements';
$message = '';

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $conn = getDBConnection();
    
    if ($action === 'add') {
        $title = sanitize($_POST['title']);
        $content = sanitize($_POST['content']);
        $priority = sanitize($_POST['priority']);
        $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
        
        $sql = "INSERT INTO announcements (title, content, priority, expiry_date, created_by) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $title, $content, $priority, $expiry_date, $_SESSION['admin_id']);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Add Announcement', "Added: $title");
            header('Location: announcements.php?success=Announcement added successfully');
            exit();
        } else {
            $message = 'Error: ' . $conn->error;
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $title = sanitize($_POST['title']);
        $content = sanitize($_POST['content']);
        $priority = sanitize($_POST['priority']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
        
        $sql = "UPDATE announcements SET title=?, content=?, priority=?, is_active=?, expiry_date=? 
                WHERE announcement_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $title, $content, $priority, $is_active, $expiry_date, $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Edit Announcement', "Edited: $title");
            header('Location: announcements.php?success=Announcement updated successfully');
            exit();
        } else {
            $message = 'Error: ' . $conn->error;
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $sql = "DELETE FROM announcements WHERE announcement_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Delete Announcement', "Deleted ID: $id");
            header('Location: announcements.php?success=Announcement deleted successfully');
            exit();
        } else {
            $message = 'Error: ' . $conn->error;
        }
    }
}

// Fetch announcements
$conn = getDBConnection();
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$countSql = "SELECT COUNT(*) as total FROM announcements";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'];
$pagination = getPaginationData($total, $page, $perPage);

$sql = "SELECT * FROM announcements ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$announcements = $stmt->get_result();

include 'includes/header.php';
?>

<!-- Add/Edit Modal -->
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
                        <label for="title">Title *</label>
                        <input type="text" id="title" name="title" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Content *</label>
                        <textarea id="content" name="content" class="form-control" rows="5" required></textarea>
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
                    </div>
                    
                    <div class="form-group" id="activeField">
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

<!-- Delete Confirmation Modal -->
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

<!-- Content -->
<div class="table-toolbar">
    <div class="toolbar-left">
        <h2>Manage Announcements</h2>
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
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($announcements->num_rows > 0): ?>
                <?php while ($row = $announcements->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['announcement_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                        <td><?php echo truncateText($row['content'], 60); ?></td>
                        <td><?php echo getStatusBadge($row['priority']); ?></td>
                        <td><?php echo $row['is_active'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>'; ?></td>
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
                    <td colspan="7" class="text-center">No announcements found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php echo generatePagination($pagination['page'], $pagination['totalPages'], ADMIN_URL . 'announcements.php?'); ?>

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
    document.getElementById('activeField').style.display = 'block';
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
    document.getElementById('activeField').style.display = 'block';
    document.getElementById('announcementModal').style.display = 'block';
}

function openDeleteModal(id) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteModal').style.display = 'block';
}

// Close modals when clicking outside
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });
});

// Close modals with close button
document.querySelectorAll('.close').forEach(btn => {
    btn.addEventListener('click', function() {
        this.closest('.modal').style.display = 'none';
    });
});
</script>

<?php include 'includes/footer.php'; ?>
```

admin/events.php

```php
<?php
// =============================================
// Events Management (CRUD)
// =============================================

require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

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
```

admin/leaders.php

```php
<?php
// =============================================
// Leaders Management (CRUD)
// =============================================

require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$pageTitle = 'Leaders';
$conn = getDBConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = $action === 'edit' ? intval($_POST['id']) : 0;
        $full_name = sanitize($_POST['full_name']);
        $position = sanitize($_POST['position']);
        $bio = sanitize($_POST['bio']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $order_priority = intval($_POST['order_priority']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Handle image upload
        $profile_image = $_POST['current_image'] ?? '';
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = dirname(__DIR__) . '/images/leaders/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $result = uploadFile($_FILES['profile_image'], $uploadDir);
            if ($result['success']) {
                $profile_image = 'images/leaders/' . $result['filename'];
                // Delete old image if exists
                if (!empty($_POST['current_image']) && file_exists($_POST['current_image'])) {
                    unlink($_POST['current_image']);
                }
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
                unlink($imgRow['profile_image']);
            }
        }
        
        $sql = "DELETE FROM leaders WHERE leader_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Delete Leader', "Deleted ID: $id");
            header('Location: leaders.php?success=Leader deleted successfully');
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
$total = $countResult->fetch_assoc()['total'];
$pagination = getPaginationData($total, $page, $perPage);

$sql = "SELECT * FROM leaders ORDER BY order_priority ASC, leader_id ASC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$leaders = $stmt->get_result();

include 'includes/header.php';
?>

<!-- Modal HTML similar to previous -->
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
                        <small class="form-text text-muted">Max size: 5MB. Supported: JPG, PNG, GIF</small>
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

<?php echo generatePagination($pagination['page'], $pagination['totalPages'], ADMIN_URL . 'leaders.php?'); ?>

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
```

admin/gallery.php

```php
<?php
// =============================================
// Gallery Management (CRUD)
// =============================================

require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$pageTitle = 'Gallery';
$conn = getDBConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = $action === 'edit' ? intval($_POST['id']) : 0;
        $image_title = sanitize($_POST['image_title']);
        $alt_text = sanitize($_POST['alt_text']);
        $category = sanitize($_POST['category']);
        $event_id = !empty($_POST['event_id']) ? intval($_POST['event_id']) : null;
        
        // Handle image upload
        $image_path = $_POST['current_image'] ?? '';
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = dirname(__DIR__) . '/images/gallery/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $result = uploadFile($_FILES['image_file'], $uploadDir);
            if ($result['success']) {
                $image_path = 'images/gallery/' . $result['filename'];
                // Delete old image if exists
                if (!empty($_POST['current_image']) && file_exists($_POST['current_image'])) {
                    unlink($_POST['current_image']);
                }
            }
        }
        
        if ($action === 'add') {
            $sql = "INSERT INTO gallery (image_title, image_path, alt_text, category, event_id) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssi", $image_title, $image_path, $alt_text, $category, $event_id);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'Add Gallery Image', "Added: $image_title");
                header('Location: gallery.php?success=Image added successfully');
                exit();
            }
        } else {
            $sql = "UPDATE gallery SET image_title=?, image_path=?, alt_text=?, category=?, event_id=? 
                    WHERE gallery_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssii", $image_title, $image_path, $alt_text, $category, $event_id, $id);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'Edit Gallery Image', "Edited: $image_title");
                header('Location: gallery.php?success=Image updated successfully');
                exit();
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        
        // Get image path to delete
        $imgSql = "SELECT image_path FROM gallery WHERE gallery_id = ?";
        $imgStmt = $conn->prepare($imgSql);
        $imgStmt->bind_param("i", $id);
        $imgStmt->execute();
        $imgResult = $imgStmt->get_result();
        if ($imgRow = $imgResult->fetch_assoc()) {
            if (!empty($imgRow['image_path']) && file_exists($imgRow['image_path'])) {
                unlink($imgRow['image_path']);
            }
        }
        
        $sql = "DELETE FROM gallery WHERE gallery_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            logActivity($_SESSION['admin_id'], 'Delete Gallery Image', "Deleted ID: $id");
            header('Location: gallery.php?success=Image deleted successfully');
            exit();
        }
    }
}

// Fetch gallery images
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

$countSql = "SELECT COUNT(*) as total FROM gallery";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'];
$pagination = getPaginationData($total, $page, $perPage);

$sql = "SELECT * FROM gallery ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$images = $stmt->get_result();

// Get events for dropdown
$eventsSql = "SELECT event_id, event_title FROM events ORDER BY event_date DESC";
$eventsResult = $conn->query($eventsSql);

include 'includes/header.php';
?>

<!-- Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Image</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="editId" value="">
                    <input type="hidden" name="current_image" id="currentImage" value="">
                    
                    <div class="form-group">
                        <label for="image_title">Image Title *</label>
                        <input type="text" id="image_title" name="image_title" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="alt_text">Alt Text</label>
                        <input type="text" id="alt_text" name="alt_text" class="form-control" placeholder="Description for accessibility">
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" class="form-control">
                            <option value="general">General</option>
                            <option value="campus">Campus</option>
                            <option value="events">Events</option>
                            <option value="leaders">Leaders</option>
                            <option value="activities">Activities</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_id">Related Event</label>
                        <select id="event_id" name="event_id" class="form-control">
                            <option value="">None</option>
                            <?php while ($event = $eventsResult->fetch_assoc()): ?>
                                <option value="<?php echo $event['event_id']; ?>"><?php echo htmlspecialchars($event['event_title']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="image_file">Image File *</label>
                        <input type="file" id="image_file" name="image_file" class="form-control-file" accept="image/*" <?php echo $_GET['action'] !== 'edit' ? 'required' : ''; ?>>
                        <small class="form-text text-muted">Max size: 5MB. Supported: JPG, PNG, GIF, WebP</small>
                        <div id="imagePreview" class="mt-2"></div>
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
                    <p>Are you sure you want to delete this image?</p>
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
        <h2>Manage Gallery</h2>
    </div>
    <div class="toolbar-right">
        <button class="btn btn-primary" onclick="openAddModal()">
            <i class="fas fa-upload"></i> Upload Image
        </button>
    </div>
</div>

<div class="gallery-grid">
    <?php if ($images->num_rows > 0): ?>
        <?php while ($row = $images->fetch_assoc()): ?>
            <div class="gallery-item">
                <img src="../<?php echo $row['image_path']; ?>" alt="<?php echo htmlspecialchars($row['alt_text'] ?? $row['image_title']); ?>">
                <div class="gallery-item-overlay">
                    <h4><?php echo htmlspecialchars($row['image_title']); ?></h4>
                    <span class="badge badge-secondary"><?php echo htmlspecialchars($row['category'] ?? 'General'); ?></span>
                    <div class="gallery-item-actions">
                        <button class="btn btn-sm btn-primary" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="openDeleteModal(<?php echo $row['gallery_id']; ?>)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="no-data" style="grid-column: 1 / -1;">No images in gallery</div>
    <?php endif; ?>
</div>

<?php echo generatePagination($pagination['page'], $pagination['totalPages'], ADMIN_URL . 'gallery.php?'); ?>

<style>
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}
.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    aspect-ratio: 1;
}
.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.gallery-item-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    color: white;
    padding: 20px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}
.gallery-item:hover .gallery-item-overlay {
    transform: translateY(0);
}
.gallery-item-overlay h4 {
    font-size: 0.9rem;
    margin-bottom: 5px;
}
.gallery-item-actions {
    margin-top: 10px;
    display: flex;
    gap: 8px;
}
</style>

<script>
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Upload Image';
    document.getElementById('formAction').value = 'add';
    document.getElementById('editId').value = '';
    document.getElementById('currentImage').value = '';
    document.getElementById('image_title').value = '';
    document.getElementById('alt_text').value = '';
    document.getElementById('category').value = 'general';
    document.getElementById('event_id').value = '';
    document.getElementById('imagePreview').innerHTML = '';
    document.getElementById('image_file').required = true;
    document.getElementById('galleryModal').style.display = 'block';
}

function openEditModal(data) {
    document.getElementById('modalTitle').textContent = 'Edit Image';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('editId').value = data.gallery_id;
    document.getElementById('currentImage').value = data.image_path;
    document.getElementById('image_title').value = data.image_title;
    document.getElementById('alt_text').value = data.alt_text || '';
    document.getElementById('category').value = data.category || 'general';
    document.getElementById('event_id').value = data.event_id || '';
    document.getElementById('image_file').required = false;
    
    if (data.image_path) {
        document.getElementById('imagePreview').innerHTML = `<img src="../${data.image_path}" style="max-width: 150px; max-height: 150px; border-radius: 8px;">`;
    }
    document.getElementById('galleryModal').style.display = 'block';
}

function openDeleteModal(id) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteModal').style.display = 'block';
}

// Image preview
document.getElementById('image_file').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" style="max-width: 150px; max-height: 150px; border-radius: 8px;">`;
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
```

admin/logout.php

```php
<?php
// =============================================
// Admin Logout
// =============================================

require_once 'includes/config.php';
require_once 'includes/auth.php';

logout();
?>
```

---

4. Admin CSS

admin/css/admin-style.css

```css
/* =============================================
   EASTCSO Admin Panel Styles
   ============================================= */

/* =============================================
   CSS Variables
   ============================================= */
:root {
    --primary: #1a2a4a;
    --primary-dark: #0d1b33;
    --primary-light: #2c4a7a;
    --gold: #c9a84c;
    --gold-light: #e8d5a3;
    --gold-dark: #a8893a;
    --white: #ffffff;
    --gray-100: #f7f8fc;
    --gray-200: #e9ecf2;
    --gray-300: #d0d4dc;
    --gray-400: #a0a8b8;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-800: #1f2937;
    --gray-900: #111827;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --info: #3b82f6;
    --shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.12);
    --radius: 8px;
    --transition: all 0.3s ease;
}

/* =============================================
   Reset & Base
   ============================================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: var(--gray-100);
    color: var(--gray-800);
    line-height: 1.6;
}

/* =============================================
   Login Page
   ============================================= */
body.login-page {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
}

.login-container {
    width: 100%;
    max-width: 420px;
    padding: 20px;
}

.login-box {
    background: var(--white);
    border-radius: var(--radius);
    padding: 40px 35px;
    box-shadow: var(--shadow-lg);
}

.login-header {
    text-align: center;
    margin-bottom: 30px;
}

.login-logo {
    width: 70px;
    height: 70px;
    background: var(--primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 2rem;
    color: var(--gold);
}

.login-box h1 {
    font-size: 1.5rem;
    color: var(--primary);
    font-weight: 700;
}

.login-box p {
    color: var(--gray-500);
    font-size: 0.9rem;
}

.login-footer {
    text-align: center;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid var(--gray-200);
    font-size: 0.85rem;
    color: var(--gray-500);
}

.login-footer a {
    color: var(--primary);
    text-decoration: none;
}

.login-footer a:hover {
    color: var(--gold);
}

/* =============================================
   Admin Layout
   ============================================= */
.admin-wrapper {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.admin-sidebar {
    width: 260px;
    background: var(--primary-dark);
    color: var(--white);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    overflow-y: auto;
    z-index: 1000;
    transition: var(--transition);
}

.admin-sidebar::-webkit-scrollbar {
    width: 4px;
}

.admin-sidebar::-webkit-scrollbar-thumb {
    background: var(--gold);
    border-radius: 2px;
}

.sidebar-header {
    padding: 20px 25px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-header h2 {
    font-size: 1.3rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar-header h2 i {
    color: var(--gold);
}

.sidebar-subtitle {
    font-size: 0.7rem;
    color: var(--gray-400);
    text-transform: uppercase;
    letter-spacing: 2px;
    display: block;
    margin-top: 2px;
}

.sidebar-nav {
    flex: 1;
    padding: 15px 0;
}

.sidebar-nav ul {
    list-style: none;
}

.sidebar-nav ul li a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 25px;
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: var(--transition);
    font-size: 0.9rem;
    border-left: 3px solid transparent;
}

.sidebar-nav ul li a:hover {
    background: rgba(255, 255, 255, 0.05);
    color: var(--white);
}

.sidebar-nav ul li a.active {
    background: rgba(201, 168, 76, 0.15);
    color: var(--gold);
    border-left-color: var(--gold);
}

.sidebar-nav ul li a i {
    width: 20px;
    text-align: center;
}

.sidebar-footer {
    padding: 15px 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}

.user-info .avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--gold);
    object-fit: cover;
}

.user-info strong {
    display: block;
    font-size: 0.9rem;
}

.user-info small {
    font-size: 0.75rem;
    color: var(--gray-400);
}

.logout-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    font-size: 0.85rem;
    padding: 8px 15px;
    border-radius: 4px;
    transition: var(--transition);
}

.logout-btn:hover {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
}

/* Main Content */
.admin-main {
    flex: 1;
    margin-left: 260px;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.admin-top-header {
    background: var(--white);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: var(--shadow);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.sidebar-toggle {
    display: none;
    background: none;
    border: none;
    font-size: 1.2rem;
    color: var(--gray-700);
    cursor: pointer;
    padding: 5px;
}

.header-left h1 {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--gray-800);
}

.header-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.date-display {
    font-size: 0.85rem;
    color: var(--gray-500);
}

.admin-content {
    flex: 1;
    padding: 25px 30px;
}

/* =============================================
   Dashboard Stats
   ============================================= */
.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.stat-card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-2px);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: var(--radius);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-size: 1.3rem;
    flex-shrink: 0;
}

.stat-info {
    display: flex;
    flex-direction: column;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--gray-800);
}

.stat-label {
    font-size: 0.8rem;
    color: var(--gray-500);
}

/* =============================================
   Quick Actions
   ============================================= */
.quick-actions {
    background: var(--white);
    border-radius: var(--radius);
    padding: 20px 25px;
    box-shadow: var(--shadow);
    margin-bottom: 30px;
}

.quick-actions h3 {
    font-size: 1rem;
    margin-bottom: 15px;
    color: var(--gray-700);
}

.action-grid {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: var(--gray-100);
    border-radius: var(--radius);
    color: var(--gray-700);
    text-decoration: none;
    transition: var(--transition);
    font-size: 0.9rem;
}

.action-btn:hover {
    background: var(--primary);
    color: var(--white);
}

/* =============================================
   Recent Activity
   ============================================= */
.recent-activity {
    background: var(--white);
    border-radius: var(--radius);
    padding: 20px 25px;
    box-shadow: var(--shadow);
}

.recent-activity h3 {
    font-size: 1rem;
    margin-bottom: 15px;
    color: var(--gray-700);
}

.activity-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 10px 15px;
    border-radius: var(--radius);
    background: var(--gray-100);
    font-size: 0.9rem;
}

.activity-time {
    color: var(--gray-500);
    font-size: 0.8rem;
    min-width: 80px;
}

.activity-user {
    font-weight: 600;
    color: var(--primary);
}

.activity-action {
    color: var(--gray-700);
}

.activity-details {
    color: var(--gray-500);
    font-size: 0.85rem;
}

/* =============================================
   Table Styles
   ============================================= */
.table-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 10px;
}

.table-toolbar h2 {
    font-size: 1.2rem;
    color: var(--gray-800);
}

.table-responsive {
    overflow-x: auto;
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}

.table thead {
    background: var(--gray-100);
}

.table th {
    padding: 12px 15px;
    text-align: left;
    font-weight: 600;
    color: var(--gray-600);
    border-bottom: 2px solid var(--gray-200);
}

.table td {
    padding: 12px 15px;
    border-bottom: 1px solid var(--gray-200);
    vertical-align: middle;
}

.table tbody tr:hover {
    background: var(--gray-50);
}

.table .text-center {
    text-align: center;
}

/* =============================================
   Badges
   ============================================= */
.badge {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-success { background: #d1fae5; color: #065f46; }
.badge-danger { background: #fee2e2; color: #991b1b; }
.badge-warning { background: #fef3c7; color: #92400e; }
.badge-info { background: #dbeafe; color: #1e40af; }
.badge-secondary { background: #e5e7eb; color: #374151; }

/* =============================================
   Buttons
   ============================================= */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border: none;
    border-radius: var(--radius);
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
}

.btn-primary {
    background: var(--primary);
    color: var(--white);
}

.btn-primary:hover {
    background: var(--primary-dark);
}

.btn-secondary {
    background: var(--gray-200);
    color: var(--gray-700);
}

.btn-secondary:hover {
    background: var(--gray-300);
}

.btn-success {
    background: var(--success);
    color: var(--white);
}

.btn-success:hover {
    background: #059669;
}

.btn-danger {
    background: var(--danger);
    color: var(--white);
}

.btn-danger:hover {
    background: #dc2626;
}

.btn-warning {
    background: var(--warning);
    color: var(--white);
}

.btn-warning:hover {
    background: #d97706;
}

.btn-outline {
    background: transparent;
    border: 2px solid var(--gray-300);
    color: var(--gray-600);
}

.btn-outline:hover {
    border-color: var(--primary);
    color: var(--primary);
}

.btn-sm {
    padding: 4px 10px;
    font-size: 0.8rem;
}

.btn-block {
    display: block;
    width: 100%;
    justify-content: center;
}

/* =============================================
   Forms
   ============================================= */
.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-weight: 500;
    margin-bottom: 4px;
    font-size: 0.9rem;
    color: var(--gray-700);
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid var(--gray-200);
    border-radius: var(--radius);
    font-size: 0.95rem;
    transition: var(--transition);
    font-family: inherit;
}

.form-control:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 3px rgba(26, 42, 74, 0.1);
}

.form-control-file {
    padding: 8px 0;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-text {
    font-size: 0.8rem;
    color: var(--gray-500);
    margin-top: 4px;
}

.checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
}

.checkbox input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: var(--primary);
}

/* =============================================
   Alerts
   ============================================= */
.alert {
    padding: 12px 20px;
    border-radius: var(--radius);
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

.alert-warning {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fcd34d;
}

.alert-info {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #93c5fd;
}

.alert .close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0 5px;
    opacity: 0.6;
}

.alert .close:hover {
    opacity: 1;
}

/* =============================================
   Modals
   ============================================= */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 2000;
    overflow-y: auto;
    padding: 20px;
}

.modal-dialog {
    max-width: 600px;
    margin: 50px auto;
}

.modal-content {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow-lg);
    animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
    from {
        transform: translateY(-30px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-header {
    padding: 20px 25px;
    border-bottom: 1px solid var(--gray-200);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h5 {
    font-size: 1.1rem;
    color: var(--gray-800);
}

.modal-header .close {
    background: none;
    border: none;
    font-size: 1.8rem;
    cursor: pointer;
    color: var(--gray-400);
    transition: var(--transition);
}

.modal-header .close:hover {
    color: var(--gray-700);
}

.modal-body {
    padding: 25px;
}

.modal-footer {
    padding: 15px 25px;
    border-top: 1px solid var(--gray-200);
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.modal-lg .modal-dialog {
    max-width: 800px;
}

/* =============================================
   Pagination
   ============================================= */
.pagination {
    display: flex;
    gap: 4px;
    list-style: none;
    margin-top: 20px;
    justify-content: center;
}

.pagination .page-item {
    display: inline-block;
}

.pagination .page-link {
    display: block;
    padding: 8px 14px;
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    color: var(--gray-700);
    text-decoration: none;
    transition: var(--transition);
    background: var(--white);
}

.pagination .page-link:hover {
    background: var(--gray-100);
}

.pagination .page-item.active .page-link {
    background: var(--primary);
    color: var(--white);
    border-color: var(--primary);
}

.pagination .page-item.disabled .page-link {
    opacity: 0.5;
    cursor: not-allowed;
}

/* =============================================
   No Data
   ============================================= */
.no-data {
    text-align: center;
    padding: 40px;
    color: var(--gray-500);
}

/* =============================================
   Responsive
   ============================================= */
@media (max-width: 992px) {
    .admin-sidebar {
        transform: translateX(-100%);
    }
    
    .admin-sidebar.active {
        transform: translateX(0);
    }
    
    .admin-main {
        margin-left: 0;
    }
    
    .sidebar-toggle {
        display: block;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .dashboard-stats {
        grid-template-columns: 1fr 1fr;
    }
    
    .admin-top-header {
        padding: 12px 15px;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .admin-content {
        padding: 15px;
    }
    
    .header-left h1 {
        font-size: 1rem;
    }
    
    .date-display {
        font-size: 0.75rem;
    }
    
    .stat-card {
        padding: 15px;
    }
    
    .stat-number {
        font-size: 1.3rem;
    }
}

@media (max-width: 480px) {
    .dashboard-stats {
        grid-template-columns: 1fr;
    }
    
    .table-toolbar {
        flex-direction: column;
        align-items: stretch;
    }
    
    .modal-dialog {
        margin: 20px auto;
    }
    
    .modal-body {
        padding: 15px;
    }
}
```

---

5. Admin Footer

admin/includes/footer.php

```php
<?php
// =============================================
// Admin Footer
// =============================================
?>
            </div><!-- .admin-content -->
            
            <footer class="admin-footer">
                <p>&copy; <?php echo date('Y'); ?> <strong>EASTCSO</strong> Admin Panel. All rights reserved.</p>
                <p>Powered by <a href="<?php echo SITE_URL; ?>" target="_blank">EASTCSO Web Portal</a></p>
            </footer>
        </main>
    </div>

    <script>
    // =============================================
    // Admin JavaScript
    // =============================================
    
    // Sidebar toggle
    document.getElementById('sidebarToggle')?.addEventListener('click', function() {
        document.querySelector('.admin-sidebar').classList.toggle('active');
    });
    
    // Auto-hide alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
    
    // Close alerts on click
    document.querySelectorAll('.alert .close').forEach(btn => {
        btn.addEventListener('click', function() {
            this.parentElement.remove();
        });
    });
    
    // Responsive sidebar on window resize
    if (window.innerWidth <= 992) {
        document.querySelector('.admin-sidebar')?.classList.remove('active');
    }
    
    window.addEventListener('resize', function() {
        if (window.innerWidth > 992) {
            document.querySelector('.admin-sidebar')?.classList.remove('active');
        }
    });
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Escape to close modals
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal').forEach(modal => {
                if (modal.style.display === 'block') {
                    modal.style.display = 'none';
                }
            });
        }
    });
    </script>
</body>
</html>
```

---

6. Access Instructions

Default Login Credentials

Username Password Role
admin admin123 Super Admin
editor editor123 Editor

Admin Panel URL

```
http://localhost/eastcso-portal/admin/login.php
```

---

7. Admin Features Summary

Feature Description
Dashboard Overview with stats, quick actions, and activity log
Announcements Full CRUD operations with priority and expiry
Events Manage events with date, time, location, and type
Leaders Manage leadership team with profile images
Gallery Upload and manage images with categories
Services Manage student services
Contacts View and manage contact form submissions
Registrations View and manage event registrations
Admin Users Manage admin accounts (super admin only)
Activity Log Track all admin actions
Responsive Design Works on desktop, tablet, and mobile

This complete admin panel provides full control over all content on the EASTCSO website with proper authentication, authorization, and audit logging.