<?php
// =============================================
// Reset Admin Password
// =============================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    $username = $_POST['username'] ?? 'admin';
    $password = $_POST['password'] ?? 'admin123';
    $full_name = $_POST['full_name'] ?? 'System Administrator';
    $email = $_POST['email'] ?? 'admin@eastcso.com';
    $role = $_POST['role'] ?? 'super_admin';
    
    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if user exists
    $check = $conn->query("SELECT * FROM admin_users WHERE username = '$username'");
    
    if ($check->num_rows > 0) {
        // Update existing user
        $sql = "UPDATE admin_users SET 
                password = '$hashedPassword',
                email = '$email',
                full_name = '$full_name',
                role = '$role',
                is_active = 1
                WHERE username = '$username'";
        
        if ($conn->query($sql)) {
            $message = "✅ Password updated successfully for '$username'!";
            $messageType = 'success';
        } else {
            $message = "❌ Update failed: " . $conn->error;
            $messageType = 'danger';
        }
    } else {
        // Insert new user
        $sql = "INSERT INTO admin_users (username, email, password, full_name, role, is_active) 
                VALUES ('$username', '$email', '$hashedPassword', '$full_name', '$role', 1)";
        
        if ($conn->query($sql)) {
            $message = "✅ Admin user '$username' created successfully!";
            $messageType = 'success';
        } else {
            $message = "❌ Insert failed: " . $conn->error;
            $messageType = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - EASTCSO Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            padding: 30px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        h1 {
            color: #1a2a4a;
            border-bottom: 3px solid #c9a84c;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .form-group { margin-bottom: 15px; }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        input[type="text"], input[type="password"], select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        input:focus, select:focus {
            border-color: #c9a84c;
            outline: none;
        }
        button {
            background: #1a2a4a;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
        }
        button:hover { background: #c9a84c; }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            flex: 1;
            font-weight: 600;
        }
        .btn-primary { background: #1a2a4a; color: white; }
        .btn-primary:hover { background: #c9a84c; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; color: white; }
        .credentials {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
        code {
            background: #e9ecef;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔑 Reset Admin Password</h1>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
                <?php if ($messageType === 'success'): ?>
                    <br><small><a href="test_login.php">Test Login</a> | <a href="login.php">Go to Login</a></small>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="admin" required>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="text" name="email" value="admin@eastcso.com">
            </div>
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="System Administrator">
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" value="admin123" required>
            </div>
            
            <div class="form-group">
                <label>Role</label>
                <select name="role">
                    <option value="super_admin">Super Admin</option>
                    <option value="admin">Admin</option>
                    <option value="editor">Editor</option>
                </select>
            </div>
            
            <button type="submit">🔓 Reset / Create Admin</button>
        </form>
        
        <div class="credentials">
            <h3>📋 Default Credentials</h3>
            <p><strong>Username:</strong> <code>admin</code></p>
            <p><strong>Password:</strong> <code>admin123</code></p>
        </div>
        
        <div class="btn-group">
            <a href="test_login.php" class="btn btn-success">🧪 Test Login</a>
            <a href="login.php" class="btn btn-primary">🔐 Go to Login</a>
        </div>
    </div>
</body>
</html>