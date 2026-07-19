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
    <link rel="stylesheet" href="css/admin-style.css">
    <!-- Favicon -->
     <link rel="icon" type="image/x-icon" href="css/logo.jpg">
    <link rel="icon" type="image/x-icon" href="../assets/images/favicon.ico">
    <link rel="shortcut icon" type="image/x-icon" href="../assets/images/favicon.ico">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <!-- LOGO IMAGE INSTEAD OF CROWN ICON -->
                <div class="sidebar-logo">
                    <img src="../assets/images/logo.jpg" alt="EASTCSO Logo" class="logo-img" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2250%22 height=%2250%22%3E%3Crect width=%2250%22 height=%2250%22 fill=%22%231a2a4a%22/%3E%3Ctext x=%2225%22 y=%2233%22 font-size=%2225%22 text-anchor=%22middle%22 fill=%22%23c9a84c%22 font-weight=%22bold%22%3EE%3C/text%3E%3C/svg%3E'">
                    <div>
                        <h2>EASTCSO</h2>
                        <span class="sidebar-subtitle">Admin Panel</span>
                    </div>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php" class="<?php echo $pageTitle == 'Dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a></li>
                    <li><a href="announcements.php" class="<?php echo $pageTitle == 'Announcements' ? 'active' : ''; ?>">
                        <i class="fas fa-bullhorn"></i> Announcements
                    </a></li>
                    <li><a href="events.php" class="<?php echo $pageTitle == 'Events' ? 'active' : ''; ?>">
                        <i class="fas fa-calendar-alt"></i> Events
                    </a></li>
                    <li><a href="leaders.php" class="<?php echo $pageTitle == 'Leaders' ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> Leaders
                    </a></li>
                    <li><a href="gallery.php" class="<?php echo $pageTitle == 'Gallery' ? 'active' : ''; ?>">
                        <i class="fas fa-images"></i> Gallery
                    </a></li>
                    <li><a href="services.php" class="<?php echo $pageTitle == 'Services' ? 'active' : ''; ?>">
                        <i class="fas fa-concierge-bell"></i> Services
                    </a></li>
                    <li><a href="contacts.php" class="<?php echo $pageTitle == 'Contacts' ? 'active' : ''; ?>">
                        <i class="fas fa-envelope"></i> Contacts
                    </a></li>
                    <li><a href="registrations.php" class="<?php echo $pageTitle == 'Registrations' ? 'active' : ''; ?>">
                        <i class="fas fa-user-plus"></i> Registrations
                    </a></li>
                    <li><a href="users.php" class="<?php echo $pageTitle == 'Users' ? 'active' : ''; ?>">
                        <i class="fas fa-user-shield"></i> Admin Users
                    </a></li>
                    <li><a href="settings.php" class="<?php echo $pageTitle == 'Settings' ? 'active' : ''; ?>">
                        <i class="fas fa-cog"></i> Settings
                    </a></li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <img src="assets/default-avatar.png" alt="Avatar" class="avatar" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2240%22 height=%2240%22%3E%3Crect width=%2240%22 height=%2240%22 fill=%22%23c9a84c%22/%3E%3Ctext x=%2220%22 y=%2226%22 font-size=%2218%22 text-anchor=%22middle%22 fill=%22white%22%3E<?php echo substr($_SESSION['admin_full_name'] ?? 'A', 0, 1); ?>%3C/text%3E%3C/svg%3E'">
                    <div>
                        <strong><?php echo $_SESSION['admin_full_name'] ?? 'Admin'; ?></strong>
                        <small><?php echo $_SESSION['admin_role'] ?? 'User'; ?></small>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn">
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
                        <a href="../index.php" target="_blank" class="btn btn-outline">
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
