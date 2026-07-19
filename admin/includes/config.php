<?php
// =============================================
// Admin Panel Configuration - COMPLETE FIXED
// =============================================

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', 'sql104.infinityfree.com');
define('DB_USER', 'if0_42260679');
define('DB_PASS', 'IGBqktYSAcLEb');
define('DB_NAME', 'if0_42260679_eastcso_portal');

// URLs
define('SITE_NAME', 'EASTCSO Admin Panel');
define('SITE_URL', 'https://eastcso.kesug.com/?i=1/');
define('ADMIN_URL', SITE_URL . 'admin/');

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =============================================
// DATABASE CONNECTION
// =============================================
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}

// =============================================
// FILE UPLOAD FUNCTIONS
// =============================================

/**
 * Get upload directory path
 * 
 * @param string $type Directory type (leaders, gallery, events, etc.)
 * @return string|false Full path to directory or false on failure
 */
function getUploadDir($type = 'general') {
    // Use absolute path from document root
    $baseDir = $_SERVER['DOCUMENT_ROOT'] . '/assets/images/';
    $dir = $baseDir . $type . '/';
    
    // Create directory if not exists
    if (!is_dir($dir)) {
        // Try to create with recursive permission
        if (!mkdir($dir, 0755, true)) {
            // If fails, try with different permissions
            if (!mkdir($dir, 0777, true)) {
                error_log("Failed to create directory: " . $dir);
                return false;
            }
        }
        // Create index.html to prevent directory listing
        @file_put_contents($dir . 'index.html', '<html><head><title>403 Forbidden</title></head><body>Forbidden</body></html>');
    }
    
    // Check if directory is writable
    if (!is_writable($dir)) {
        @chmod($dir, 0777);
    }
    
    return $dir;
}

/**
 * Upload a single file with validation
 * 
 * @param array $file $_FILES array
 * @param string $targetDir Target directory path
 * @param array $allowedTypes Allowed file extensions
 * @param int $maxSize Maximum file size in bytes (default: 5MB)
 * @return array ['success' => bool, 'filename' => string, 'path' => string, 'error' => string]
 */
function uploadFile($file, $targetDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'], $maxSize = 5242880) {
    // Check if file was uploaded
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
        ];
        $errorMsg = $errors[$file['error']] ?? 'Unknown upload error';
        return ['success' => false, 'error' => $errorMsg];
    }
    
    // Get file info
    $fileName = $file['name'];
    $fileTmp = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Check file type
    if (!in_array($fileExt, $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes)];
    }
    
    // Check file size
    if ($fileSize > $maxSize) {
        $maxSizeMB = $maxSize / 1024 / 1024;
        return ['success' => false, 'error' => "File too large. Max size: {$maxSizeMB}MB"];
    }
    
    // Check if target directory exists and is writable
    if (empty($targetDir) || $targetDir === false) {
        return ['success' => false, 'error' => 'Invalid upload directory'];
    }
    
    // Create directory if not exists
    if (!is_dir($targetDir)) {
        if (!mkdir($targetDir, 0755, true)) {
            return ['success' => false, 'error' => 'Failed to create upload directory: ' . $targetDir];
        }
        @file_put_contents($targetDir . 'index.html', '<html><head><title>403 Forbidden</title></head><body>Forbidden</body></html>');
    }
    
    // Check directory is writable
    if (!is_writable($targetDir)) {
        @chmod($targetDir, 0777);
        if (!is_writable($targetDir)) {
            return ['success' => false, 'error' => 'Upload directory is not writable: ' . $targetDir];
        }
    }
    
    // Generate unique filename
    $newFilename = time() . '_' . bin2hex(random_bytes(8)) . '.' . $fileExt;
    $targetPath = $targetDir . $newFilename;
    
    // Move uploaded file
    if (move_uploaded_file($fileTmp, $targetPath)) {
        // Set proper permissions
        @chmod($targetPath, 0644);
        return [
            'success' => true,
            'filename' => $newFilename,
            'path' => $targetPath,
            'relative_path' => 'assets/images/' . $type . '/' . $newFilename
        ];
    }
    
    return ['success' => false, 'error' => 'Failed to move uploaded file to: ' . $targetPath];
}

/**
 * Delete a file
 * 
 * @param string $filePath Path to file
 * @return bool True on success, false on failure
 */
function deleteFile($filePath) {
    if (empty($filePath)) {
        return false;
    }
    
    // Full path
    $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $filePath;
    
    // Check if file exists and is not a directory
    if (file_exists($fullPath) && is_file($fullPath)) {
        return @unlink($fullPath);
    }
    
    // Try relative path
    if (file_exists($filePath) && is_file($filePath)) {
        return @unlink($filePath);
    }
    
    return false;
}

/**
 * Get image dimensions and info
 * 
 * @param string $filePath Path to image
 * @return array|null Array with width, height, mime, or null on failure
 */
function getImageInfo($filePath) {
    $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $filePath;
    
    if (!file_exists($fullPath)) {
        if (!file_exists($filePath)) {
            return null;
        }
        $fullPath = $filePath;
    }
    
    $info = @getimagesize($fullPath);
    if ($info === false) {
        return null;
    }
    
    return [
        'width' => $info[0],
        'height' => $info[1],
        'mime' => $info['mime']
    ];
}

// =============================================
// HELPER FUNCTIONS
// =============================================

function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . ADMIN_URL . 'login.php');
        exit();
    }
}

function verifyLogin($username, $password) {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM admin_users WHERE (username = ? OR email = ?) AND is_active = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['admin_id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_full_name'] = $user['full_name'];
            $_SESSION['admin_role'] = $user['role'];
            return true;
        }
    }
    return false;
}

function logout() {
    session_destroy();
    header('Location: ' . ADMIN_URL . 'login.php');
    exit();
}

function logActivity($admin_id, $action, $details = '') {
    $conn = getDBConnection();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $sql = "INSERT INTO admin_logs (admin_id, action, details, ip_address) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $admin_id, $action, $details, $ip);
    return $stmt->execute();
}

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
        $counts[$key] = $result ? $result->fetch_assoc()['count'] : 0;
    }
    return $counts;
}

function getRecentActivities($limit = 10) {
    $conn = getDBConnection();
    $sql = "SELECT l.*, u.full_name as admin_name 
            FROM admin_logs l 
            LEFT JOIN admin_users u ON l.admin_id = u.admin_id 
            ORDER BY l.created_at DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}

function formatDate($date, $format = 'M d, Y H:i') {
    if (!$date) return '-';
    return date($format, strtotime($date));
}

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

function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

function getPaginationData($total, $page, $perPage = 10) {
    $totalPages = ceil($total / $perPage);
    $page = max(1, min($page, $totalPages));
    return [
        'page' => $page,
        'totalPages' => $totalPages,
        'offset' => ($page - 1) * $perPage,
        'perPage' => $perPage,
        'total' => $total
    ];
}

function generatePagination($currentPage, $totalPages, $baseUrl) {
    if ($totalPages <= 1) return '';
    
    $html = '<nav><ul class="pagination">';
    
    if ($currentPage > 1) {
        $html .= "<li class='page-item'><a class='page-link' href='{$baseUrl}page=" . ($currentPage - 1) . "'>&laquo;</a></li>";
    }
    
    for ($i = 1; $i <= $totalPages; $i++) {
        $active = $i == $currentPage ? 'active' : '';
        $html .= "<li class='page-item {$active}'><a class='page-link' href='{$baseUrl}page={$i}'>{$i}</a></li>";
    }
    
    if ($currentPage < $totalPages) {
        $html .= "<li class='page-item'><a class='page-link' href='{$baseUrl}page=" . ($currentPage + 1) . "'>&raquo;</a></li>";
    }
    
    $html .= '</ul></nav>';
    return $html;
}

// =============================================
// ROLE MANAGEMENT FUNCTIONS
// =============================================

/**
 * Check if user has a specific role
 * @param string $role Role to check (super_admin, admin, editor)
 * @return bool True if user has role
 */
function hasRole($role) {
    if (!isLoggedIn()) return false;
    $userRole = $_SESSION['admin_role'] ?? '';
    
    // Super admin has all permissions
    if ($userRole === 'super_admin') return true;
    
    return $userRole === $role;
}

/**
 * Require a specific role - redirects if not authorized
 * @param string $role Role required
 */
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        header('Location: ' . ADMIN_URL . 'dashboard.php?error=Unauthorized access');
        exit();
    }
}

/**
 * Check if user is super admin
 * @return bool
 */
function isSuperAdmin() {
    return hasRole('super_admin');
}

/**
 * Check if user is admin or higher
 * @return bool
 */
function isAdmin() {
    return hasRole('admin') || hasRole('super_admin');
}

/**
 * Check if user has edit permissions
 * @return bool
 */
function canEdit() {
    return hasRole('editor') || hasRole('admin') || hasRole('super_admin');
}
?>
