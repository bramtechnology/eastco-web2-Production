<?php
// =============================================
// Admin Settings
// =============================================

require_once 'includes/config.php';  // ONLY THIS

requireLogin();

$pageTitle = 'Settings';
$conn = getDBConnection();

include 'includes/header.php';
?>

<div class="settings-container">
    <h2>Site Settings</h2>
    
    <div class="settings-section">
        <h3>General Settings</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Site Name</label>
                <input type="text" class="form-control" value="<?php echo SITE_NAME; ?>" disabled>
                <small class="form-text">Configure in config.php</small>
            </div>
            
            <div class="form-group">
                <label>Site URL</label>
                <input type="text" class="form-control" value="<?php echo SITE_URL; ?>" disabled>
                <small class="form-text">Configure in config.php</small>
            </div>
        </form>
    </div>
    
    <div class="settings-section">
        <h3>Database Info</h3>
        <table class="table table-striped">
            <tr>
                <th>Database</th>
                <td><?php echo DB_NAME; ?></td>
            </tr>
            <tr>
                <th>Host</th>
                <td><?php echo DB_HOST; ?></td>
            </tr>
            <tr>
                <th>User</th>
                <td><?php echo DB_USER; ?></td>
            </tr>
        </table>
    </div>
    
    <div class="settings-section">
        <h3>System Info</h3>
        <table class="table table-striped">
            <tr>
                <th>PHP Version</th>
                <td><?php echo phpversion(); ?></td>
            </tr>
            <tr>
                <th>Server</th>
                <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
            </tr>
            <tr>
                <th>Logged in as</th>
                <td><?php echo $_SESSION['admin_full_name']; ?> (<?php echo $_SESSION['admin_role']; ?>)</td>
            </tr>
        </table>
    </div>
</div>

<style>
.settings-container {
    max-width: 800px;
    margin: 0 auto;
}
.settings-section {
    background: var(--white);
    padding: 20px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    margin-bottom: 20px;
}
.settings-section h3 {
    color: var(--primary);
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--gold);
}
</style>

<?php include 'includes/footer.php'; ?>