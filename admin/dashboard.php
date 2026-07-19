<?php
// =============================================
// Admin Dashboard - Modern UI/UX
// =============================================

require_once 'includes/config.php';
requireLogin();

$pageTitle = 'Dashboard';
$counts = getDashboardCounts();
$recentActivities = getRecentActivities(10);

// =============================================
// FIX: Define missing functions with proper connection handling
// =============================================
if (!function_exists('getRecentAnnouncements')) {
    function getRecentAnnouncements($limit = 5) {
        $conn = getDBConnection(); // Get fresh connection
        if (!$conn) {
            return [];
        }
        $sql = "SELECT * FROM announcements WHERE is_active = 1 ORDER BY created_at DESC LIMIT ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }
}

if (!function_exists('getRecentRegistrations')) {
    function getRecentRegistrations($limit = 5) {
        $conn = getDBConnection(); // Get fresh connection
        if (!$conn) {
            return [];
        }
        $sql = "SELECT * FROM event_registrations ORDER BY registration_date DESC LIMIT ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }
}

include 'includes/header.php';
?>

<style>
/* =============================================
DASHBOARD MODERN STYLES
============================================= */

/* Welcome Section */
.welcome-banner {
    background: linear-gradient(135deg, #1a2a4a 0%, #2c4a7a 50%, #1a2a4a 100%);
    border-radius: 16px;
    padding: 30px 35px;
    margin-bottom: 28px;
    color: #ffffff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(26, 42, 74, 0.25);
}

.welcome-banner::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(201, 168, 76, 0.10) 0%, transparent 70%);
    border-radius: 50%;
}

.welcome-banner::after {
    content: '';
    position: absolute;
    bottom: -40%;
    left: -5%;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(201, 168, 76, 0.06) 0%, transparent 70%);
    border-radius: 50%;
}

.welcome-banner .welcome-text {
    position: relative;
    z-index: 1;
}

.welcome-banner .welcome-text h2 {
    font-size: 1.6rem;
    font-weight: 700;
    margin: 0 0 4px 0;
}

.welcome-banner .welcome-text h2 span {
    color: #c9a84c;
}

.welcome-banner .welcome-text p {
    margin: 0;
    opacity: 0.8;
    font-size: 0.95rem;
}

.welcome-banner .welcome-date {
    background: rgba(255, 255, 255, 0.08);
    padding: 10px 22px;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(10px);
    text-align: center;
    position: relative;
    z-index: 1;
}

.welcome-banner .welcome-date .day {
    font-size: 1.2rem;
    font-weight: 700;
    color: #c9a84c;
    display: block;
}

.welcome-banner .welcome-date .full-date {
    font-size: 0.75rem;
    opacity: 0.7;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.stat-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 20px 22px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 16px;
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.10);
}

.stat-card .stat-icon {
    width: 50px;
    height: 50px;
    min-width: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.3rem;
}

.stat-card .stat-info {
    flex: 1;
}

.stat-card .stat-number {
    font-size: 1.6rem;
    font-weight: 800;
    color: #1a2a4a;
    display: block;
    line-height: 1.2;
}

.stat-card .stat-label {
    font-size: 0.8rem;
    color: #6b7280;
    font-weight: 500;
}

.stat-card .stat-trend {
    font-size: 0.65rem;
    font-weight: 600;
    padding: 2px 10px;
    border-radius: 50px;
    display: inline-block;
    margin-top: 3px;
}

.stat-trend.up {
    background: #d1fae5;
    color: #065f46;
}

.stat-trend.down {
    background: #fee2e2;
    color: #991b1b;
}

.stat-trend.neutral {
    background: #f3f4f6;
    color: #6b7280;
}

/* Quick Actions */
.quick-actions {
    background: #ffffff;
    border-radius: 14px;
    padding: 24px 28px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    margin-bottom: 28px;
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.quick-actions h3 {
    font-size: 1rem;
    font-weight: 700;
    color: #1a2a4a;
    margin: 0 0 16px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.quick-actions h3 i {
    color: #c9a84c;
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
}

.action-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 18px;
    background: #f5f6fa;
    border-radius: 10px;
    color: #1a2a4a;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    text-decoration: none;
    border: 2px solid transparent;
}

.action-btn:hover {
    background: #c9a84c;
    color: #0d1b33;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(201, 168, 76, 0.30);
    text-decoration: none;
}

.action-btn i {
    font-size: 1rem;
}

/* Two Column Layout */
.dashboard-grid {
    display: grid;
    grid-template-columns: 1.5fr 0.5fr;
    gap: 22px;
}

/* Recent Activity */
.recent-activity {
    background: #ffffff;
    border-radius: 14px;
    padding: 24px 28px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.recent-activity h3 {
    font-size: 1rem;
    font-weight: 700;
    color: #1a2a4a;
    margin: 0 0 16px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.recent-activity h3 i {
    color: #c9a84c;
}

.activity-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    background: #f8f9fc;
    border-radius: 10px;
    transition: all 0.3s ease;
    border-left: 3px solid #c9a84c;
    flex-wrap: wrap;
}

.activity-item:hover {
    background: #f0f1f5;
    transform: translateX(4px);
}

.activity-item .activity-dot {
    width: 8px;
    height: 8px;
    min-width: 8px;
    border-radius: 50%;
    background: #c9a84c;
}

.activity-item .activity-content {
    flex: 1;
    min-width: 120px;
}

.activity-item .activity-content .action-text {
    font-weight: 600;
    color: #1a2a4a;
    font-size: 0.85rem;
}

.activity-item .activity-content .action-details {
    color: #6b7280;
    font-size: 0.8rem;
    display: block;
}

.activity-item .activity-time {
    font-size: 0.7rem;
    color: #9ca3af;
    white-space: nowrap;
}

.activity-item .activity-user {
    font-size: 0.7rem;
    font-weight: 600;
    color: #a8893a;
    background: rgba(201, 168, 76, 0.10);
    padding: 2px 12px;
    border-radius: 50px;
    white-space: nowrap;
}

/* Right Sidebar */
.dashboard-sidebar {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.sidebar-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 20px 22px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.sidebar-card .card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.sidebar-card .card-header h4 {
    font-size: 0.85rem;
    font-weight: 700;
    color: #1a2a4a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.sidebar-card .card-header h4 i {
    color: #c9a84c;
    font-size: 0.8rem;
}

.sidebar-card .card-header .view-link {
    font-size: 0.7rem;
    color: #c9a84c;
    font-weight: 600;
    text-decoration: none;
}

.sidebar-card .card-header .view-link:hover {
    text-decoration: underline;
}

.entry-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.entry-item:last-child {
    border-bottom: none;
}

.entry-item .entry-title {
    font-size: 0.82rem;
    color: #1a2a4a;
    font-weight: 500;
}

.entry-item .entry-meta {
    font-size: 0.65rem;
    color: #9ca3af;
}

.entry-item .entry-badge {
    font-size: 0.55rem;
    font-weight: 700;
    padding: 2px 10px;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.entry-badge.pending {
    background: #fef3c7;
    color: #92400e;
}

.entry-badge.active {
    background: #d1fae5;
    color: #065f46;
}

.entry-badge.upcoming {
    background: #dbeafe;
    color: #1e40af;
}

.entry-badge.past {
    background: #f3f4f6;
    color: #6b7280;
}

.entry-badge.new {
    background: #fce4ec;
    color: #c62828;
}

/* No Data */
.no-data {
    text-align: center;
    padding: 25px 15px;
    color: #9ca3af;
    font-size: 0.85rem;
}

.no-data i {
    font-size: 1.5rem;
    color: #d1d5db;
    display: block;
    margin-bottom: 8px;
}

/* =============================================
RESPONSIVE
============================================= */
@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 992px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .action-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
    .welcome-banner {
        flex-direction: column;
        align-items: flex-start;
        padding: 24px 28px;
    }
    .welcome-banner .welcome-date {
        width: 100%;
        text-align: left;
    }
}

@media (max-width: 576px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    .action-grid {
        grid-template-columns: 1fr;
    }
    .welcome-banner {
        padding: 20px;
    }
    .welcome-banner .welcome-text h2 {
        font-size: 1.2rem;
    }
    .quick-actions {
        padding: 18px;
    }
    .recent-activity {
        padding: 18px;
    }
    .sidebar-card {
        padding: 16px;
    }
    .stat-card {
        padding: 16px;
    }
    .stat-card .stat-number {
        font-size: 1.3rem;
    }
    .activity-item {
        flex-wrap: wrap;
    }
    .activity-item .activity-user {
        margin-left: 20px;
    }
}

/* Dark Mode Support */
@media (prefers-color-scheme: dark) {
    .stat-card,
    .quick-actions,
    .recent-activity,
    .sidebar-card {
        background: #1a1a2e;
        border-color: rgba(255, 255, 255, 0.06);
    }
    .stat-card .stat-number {
        color: #ffffff;
    }
    .quick-actions h3,
    .recent-activity h3,
    .sidebar-card .card-header h4 {
        color: #ffffff;
    }
    .action-btn {
        background: rgba(255, 255, 255, 0.06);
        color: #e2e8f0;
    }
    .action-btn:hover {
        background: #c9a84c;
        color: #0d1b33;
    }
    .activity-item {
        background: rgba(255, 255, 255, 0.04);
    }
    .activity-item:hover {
        background: rgba(255, 255, 255, 0.08);
    }
    .activity-item .activity-content .action-text {
        color: #e2e8f0;
    }
    .entry-item {
        border-bottom-color: rgba(255, 255, 255, 0.06);
    }
    .entry-item .entry-title {
        color: #e2e8f0;
    }
    .entry-item .entry-meta {
        color: #6b7280;
    }
    .welcome-banner .welcome-date {
        background: rgba(255, 255, 255, 0.04);
    }
}
</style>

<!-- =============================================
DASHBOARD CONTENT
============================================= -->

<!-- Welcome Banner -->
<div class="welcome-banner">
    <div class="welcome-text">
        <h2>Welcome back, <span><?php echo htmlspecialchars($_SESSION['admin_full_name'] ?? 'Admin'); ?></span> 👋</h2>
        <p>Here's what's happening with your EASTCSO management today.</p>
    </div>
    <div class="welcome-date">
        <span class="day"><?php echo date('l'); ?></span>
        <span class="full-date"><?php echo date('F j, Y'); ?></span>
    </div>
</div>

<!-- Dashboard Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #4CAF50, #2E7D32);">
            <i class="fas fa-bullhorn"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['announcements']; ?></span>
            <span class="stat-label">Active Announcements</span>
            <span class="stat-trend up"><i class="fas fa-arrow-up"></i> 12%</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #2196F3, #0D47A1);">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['events']; ?></span>
            <span class="stat-label">Total Events</span>
            <span class="stat-trend up"><i class="fas fa-arrow-up"></i> 8%</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #FF9800, #E65100);">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['leaders']; ?></span>
            <span class="stat-label">Active Leaders</span>
            <span class="stat-trend up"><i class="fas fa-arrow-up"></i> 5%</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #E91E63, #880E4F);">
            <i class="fas fa-images"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['gallery']; ?></span>
            <span class="stat-label">Gallery Images</span>
            <span class="stat-trend up"><i class="fas fa-arrow-up"></i> 3%</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #9C27B0, #4A148C);">
            <i class="fas fa-concierge-bell"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['services']; ?></span>
            <span class="stat-label">Active Services</span>
            <span class="stat-trend down"><i class="fas fa-arrow-down"></i> 2%</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #F44336, #B71C1C);">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['contacts']; ?></span>
            <span class="stat-label">New Contacts</span>
            <span class="stat-trend up"><i class="fas fa-arrow-up"></i> 15%</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #795548, #3E2723);">
            <i class="fas fa-user-plus"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['registrations']; ?></span>
            <span class="stat-label">Pending Registrations</span>
            <span class="stat-trend up"><i class="fas fa-arrow-up"></i> 20%</span>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #607D8B, #263238);">
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?php echo $counts['users']; ?></span>
            <span class="stat-label">Admin Users</span>
            <span class="stat-trend neutral"><i class="fas fa-minus"></i> 0%</span>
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

<!-- Dashboard Two Column Layout -->
<div class="dashboard-grid">
    <!-- Recent Activity -->
    <div class="recent-activity">
        <h3><i class="fas fa-clock"></i> Recent Activity</h3>
        <div class="activity-list">
            <?php if (count($recentActivities) > 0): ?>
                <?php foreach ($recentActivities as $activity): ?>
                    <div class="activity-item">
                        <span class="activity-dot"></span>
                        <div class="activity-content">
                            <span class="action-text"><?php echo htmlspecialchars($activity['action']); ?></span>
                            <span class="action-details"><?php echo htmlspecialchars($activity['details'] ?? ''); ?></span>
                        </div>
                        <span class="activity-user"><?php echo htmlspecialchars($activity['admin_name'] ?? 'System'); ?></span>
                        <span class="activity-time"><?php echo formatDate($activity['created_at'], 'M d, H:i'); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-inbox"></i>
                    No recent activity
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Sidebar -->
    <div class="dashboard-sidebar">
        <!-- Recent Announcements -->
        <div class="sidebar-card">
            <div class="card-header">
                <h4><i class="fas fa-bullhorn"></i> Recent Announcements</h4>
                <a href="announcements.php" class="view-link">View All</a>
            </div>
            <?php 
            try {
                $recentAnnouncements = getRecentAnnouncements(5);
                if (count($recentAnnouncements) > 0): 
            ?>
                <?php foreach ($recentAnnouncements as $item): ?>
                    <div class="entry-item">
                        <span class="entry-title"><?php echo htmlspecialchars($item['title'] ?? 'Untitled'); ?></span>
                        <span class="entry-meta"><?php echo isset($item['created_at']) ? date('M d', strtotime($item['created_at'])) : ''; ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data" style="padding: 12px 0;">
                    <i class="fas fa-bullhorn" style="font-size: 1.2rem;"></i>
                    No announcements
                </div>
            <?php endif; ?>
            <?php } catch (Exception $e) { ?>
                <div class="no-data" style="padding: 12px 0;">
                    <i class="fas fa-exclamation-circle" style="font-size: 1.2rem;"></i>
                    Unable to load announcements
                </div>
            <?php } ?>
        </div>

        <!-- Recent Registrations -->
        <div class="sidebar-card">
            <div class="card-header">
                <h4><i class="fas fa-user-plus"></i> Recent Registrations</h4>
                <a href="registrations.php" class="view-link">View All</a>
            </div>
            <?php 
            try {
                $recentRegistrations = getRecentRegistrations(5);
                if (count($recentRegistrations) > 0): 
            ?>
                <?php foreach ($recentRegistrations as $item): ?>
                    <div class="entry-item">
                        <span class="entry-title"><?php echo htmlspecialchars($item['full_name'] ?? 'Unknown'); ?></span>
                        <span class="entry-badge <?php echo $item['status'] ?? 'pending'; ?>">
                            <?php echo ucfirst($item['status'] ?? 'Pending'); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data" style="padding: 12px 0;">
                    <i class="fas fa-user-plus" style="font-size: 1.2rem;"></i>
                    No registrations
                </div>
            <?php endif; ?>
            <?php } catch (Exception $e) { ?>
                <div class="no-data" style="padding: 12px 0;">
                    <i class="fas fa-exclamation-circle" style="font-size: 1.2rem;"></i>
                    Unable to load registrations
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>