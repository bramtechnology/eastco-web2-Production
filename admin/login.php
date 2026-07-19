<?php
// =============================================
// Admin Login Page - Modern UI/UX
// =============================================

require_once 'includes/config.php';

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
    <link rel="icon" type="image/x-icon" href="css/logo.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* =============================================
        LOGIN PAGE MODERN STYLES
        ============================================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f2f5;
            padding: 20px;
        }

        /* Background Pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(ellipse at 10% 20%, rgba(26, 42, 74, 0.05) 0%, transparent 50%),
                radial-gradient(ellipse at 90% 80%, rgba(201, 168, 76, 0.05) 0%, transparent 50%),
                linear-gradient(135deg, #1a2a4a 0%, #2c4a7a 100%);
            z-index: -1;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
        }

        .login-box {
            background: #ffffff;
            border-radius: 20px;
            padding: 45px 40px 35px;
            box-shadow: 0 20px 60px rgba(26, 42, 74, 0.12), 0 8px 24px rgba(26, 42, 74, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .login-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #c9a84c, #e8d5a3, #c9a84c);
            background-size: 200% 100%;
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%, 100% { background-position: -200% 0; }
            50% { background-position: 200% 0; }
        }

        /* Logo Section */
        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(26, 42, 74, 0.2);
            position: relative;
            overflow: hidden;
            border: 3px solid #c9a84c;
            padding: 4px;
            background: #ffffff;
        }

        .login-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .login-logo::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background: linear-gradient(135deg, #c9a84c, transparent 50%, #c9a84c);
            z-index: -1;
            opacity: 0.3;
        }

        .login-header h1 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #1a2a4a;
            letter-spacing: -0.5px;
        }

        .login-header h1 span {
            color: #c9a84c;
        }

        .login-header p {
            color: #6b7280;
            font-size: 0.9rem;
            margin-top: 4px;
            font-weight: 400;
        }

        /* Alert Messages */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .alert-danger i {
            color: #dc2626;
            font-size: 1.1rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 0.85rem;
            color: #1a2a4a;
            margin-bottom: 6px;
        }

        .form-group label i {
            color: #c9a84c;
            margin-right: 6px;
            font-size: 0.8rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .input-wrapper .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            cursor: pointer;
            transition: all 0.3s ease;
            background: none;
            border: none;
            font-size: 0.95rem;
            padding: 4px;
        }

        .input-wrapper .toggle-password:hover {
            color: #c9a84c;
        }

        .form-control {
            width: 100%;
            padding: 13px 16px 13px 44px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: #f8fafc;
            color: #1a202c;
        }

        .form-control:focus {
            border-color: #c9a84c;
            outline: none;
            box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.12);
            background: #ffffff;
        }

        .form-control:focus + i {
            color: #c9a84c;
        }

        .form-control::placeholder {
            color: #a0aec0;
        }

        /* Remember Me & Forgot Password */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .form-options .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #6b7280;
            cursor: pointer;
        }

        .form-options .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #c9a84c;
            cursor: pointer;
        }

        .form-options .forgot-link {
            font-size: 0.85rem;
            color: #c9a84c;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .form-options .forgot-link:hover {
            color: #a8893a;
            text-decoration: underline;
        }

        /* Button */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 15px 24px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transition: width 0.6s, height 0.6s, top 0.6s, left 0.6s;
        }

        .btn:active::after {
            width: 300px;
            height: 300px;
            top: -100px;
            left: -100px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #c9a84c, #a8893a);
            color: #0d1b33;
            box-shadow: 0 4px 16px rgba(201, 168, 76, 0.35);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(201, 168, 76, 0.45);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary i {
            font-size: 1rem;
        }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .login-footer p {
            font-size: 0.8rem;
            color: #6b7280;
            margin: 4px 0;
        }

        .login-footer p strong {
            color: #1a2a4a;
            font-weight: 700;
        }

        .login-footer .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #1a2a4a;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .login-footer .back-link:hover {
            color: #c9a84c;
            transform: translateX(-3px);
        }

        .login-footer .back-link i {
            font-size: 0.8rem;
        }

        /* =============================================
        RESPONSIVE
        ============================================= */
        @media (max-width: 480px) {
            .login-box {
                padding: 32px 24px 28px;
                border-radius: 16px;
            }

            .login-logo {
                width: 64px;
                height: 64px;
            }

            .login-header h1 {
                font-size: 1.3rem;
            }

            .form-control {
                padding: 12px 14px 12px 40px;
                font-size: 0.9rem;
                border-radius: 10px;
            }

            .input-wrapper i {
                left: 12px;
                font-size: 0.85rem;
            }

            .btn {
                padding: 13px 20px;
                font-size: 0.9rem;
                border-radius: 10px;
            }

            .form-options {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }

            .login-footer p {
                font-size: 0.75rem;
            }
        }

        @media (max-width: 360px) {
            .login-box {
                padding: 24px 16px 20px;
            }

            .login-header h1 {
                font-size: 1.1rem;
            }

            .login-logo {
                width: 54px;
                height: 54px;
            }
        }

        /* =============================================
        DARK MODE SUPPORT
        ============================================= */
        @media (prefers-color-scheme: dark) {
            body {
                background: #0f0f1a;
            }

            body::before {
                background: 
                    radial-gradient(ellipse at 10% 20%, rgba(26, 42, 74, 0.15) 0%, transparent 50%),
                    radial-gradient(ellipse at 90% 80%, rgba(201, 168, 76, 0.08) 0%, transparent 50%),
                    linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 100%);
            }

            .login-box {
                background: #1a1a2e;
                border-color: rgba(255, 255, 255, 0.06);
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            }

            .login-header h1 {
                color: #ffffff;
            }

            .login-header p {
                color: #a0aec0;
            }

            .form-group label {
                color: #e2e8f0;
            }

            .form-control {
                background: #242438;
                border-color: #2d2d44;
                color: #e2e8f0;
            }

            .form-control:focus {
                background: #2a2a42;
                border-color: #c9a84c;
            }

            .form-control::placeholder {
                color: #4a4a66;
            }

            .form-options .remember-me {
                color: #a0aec0;
            }

            .login-footer {
                border-top-color: #2d2d44;
            }

            .login-footer p {
                color: #a0aec0;
            }

            .login-footer p strong {
                color: #e2e8f0;
            }

            .login-footer .back-link {
                color: #e2e8f0;
            }

            .login-footer .back-link:hover {
                color: #c9a84c;
            }

            .alert-danger {
                background: #2d1a1a;
                color: #fca5a5;
                border-color: #4a1a1a;
            }

            .alert-danger i {
                color: #f87171;
            }

            .login-logo {
                background: #1a1a2e;
                border-color: #c9a84c;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <!-- Header with Logo Image -->
            <div class="login-header">
                <div class="login-logo">
                    <img src="css/logo.jpg" alt="EASTCSO Logo" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2280%22 height=%2280%22%3E%3Crect width=%2280%22 height=%2280%22 fill=%22%231a2a4a%22/%3E%3Ctext x=%2240%22 y=%2250%22 font-size=%2236%22 text-anchor=%22middle%22 fill=%22%23c9a84c%22 font-weight=%22bold%22%3EE%3C/text%3E%3C/svg%3E'">
                </div>
                <h1>EAST<span>CSO</span></h1>
                <p>Admin Panel Login</p>
            </div>
            
            <!-- Error Message -->
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form method="POST" action="" autocomplete="off">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Username or Email</label>
                    <div class="input-wrapper">
                        <input type="text" id="username" name="username" class="form-control" 
                               placeholder="Enter your username" required autofocus
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Enter your password" required>
                        <i class="fas fa-lock"></i>
                        <button type="button" class="toggle-password" onclick="togglePassword()" aria-label="Toggle password visibility">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" checked>
                        Remember me
                    </label>
                    <a href="#" class="forgot-link">Forgot Password?</a>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>
            
            <!-- Footer -->
            <div class="login-footer">
                <p>Default login: <strong>admin</strong> / <strong>admin123</strong></p>
                <a href="<?php echo SITE_URL; ?>" class="back-link">
                    <i class="fas fa-arrow-left"></i> Back to Website
                </a>
            </div>
        </div>
    </div>

    <!-- =============================================
    JAVASCRIPT
    ============================================= -->
    <script>
        // =============================================
        // Toggle Password Visibility
        // =============================================
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        }

        // =============================================
        // Enter key support for login
        // =============================================
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const form = document.querySelector('form');
                if (form) {
                    form.submit();
                }
            }
        });

        // =============================================
        // Auto-focus on username field
        // =============================================
        document.addEventListener('DOMContentLoaded', function() {
            const usernameField = document.getElementById('username');
            if (usernameField) {
                usernameField.focus();
            }
        });

        // =============================================
        // Show/hide password with keyboard shortcut
        // =============================================
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                togglePassword();
            }
        });
    </script>
</body>
</html>