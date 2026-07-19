<?php
// =============================================
// EASTCSO Contact - Database Connected
// =============================================

require_once '../admin/includes/config.php';

$conn = getDBConnection();

// Handle Contact Form Submission
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // =============================================
    // CONTACT FORM SUBMISSION
    // =============================================
    if ($action === 'contact') {
        $full_name = isset($_POST['full_name']) ? sanitize($_POST['full_name']) : '';
        $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
        $subject = isset($_POST['subject']) ? sanitize($_POST['subject']) : '';
        $message_text = isset($_POST['message']) ? sanitize($_POST['message']) : '';
        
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
        if (empty($message_text)) {
            $errors[] = 'Message is required';
        }
        
        if (empty($errors)) {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $sql = "INSERT INTO contacts (full_name, email, subject, message, ip_address) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $full_name, $email, $subject, $message_text, $ip);
            
            if ($stmt->execute()) {
                $message = 'Your message has been sent successfully! We will get back to you soon.';
                $messageType = 'success';
            } else {
                $message = 'Failed to send message. Please try again.';
                $messageType = 'danger';
            }
        } else {
            $message = implode('<br>', $errors);
            $messageType = 'danger';
        }
    }
    
    // =============================================
    // EVENT REGISTRATION SUBMISSION
    // =============================================
    elseif ($action === 'register') {
        $event_id = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;
        $full_name = isset($_POST['reg_full_name']) ? sanitize($_POST['reg_full_name']) : '';
        $email = isset($_POST['reg_email']) ? sanitize($_POST['reg_email']) : '';
        $phone = isset($_POST['reg_phone']) ? sanitize($_POST['reg_phone']) : '';
        $registration_no = isset($_POST['reg_registration_no']) ? sanitize($_POST['reg_registration_no']) : '';
        
        $errors = array();
        
        if (empty($event_id)) {
            $errors[] = 'Please select an event';
        }
        if (empty($full_name)) {
            $errors[] = 'Full name is required';
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required';
        }
        
        if (empty($errors)) {
            $sql = "INSERT INTO event_registrations (event_id, full_name, email, phone, registration_no, status) 
                    VALUES (?, ?, ?, ?, ?, 'pending')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issss", $event_id, $full_name, $email, $phone, $registration_no);
            
            if ($stmt->execute()) {
                $message = 'Registration successful! You will receive a confirmation email soon.';
                $messageType = 'success';
            } else {
                $message = 'Registration failed. Please try again.';
                $messageType = 'danger';
            }
        } else {
            $message = implode('<br>', $errors);
            $messageType = 'danger';
        }
    }
}

// Fetch events for registration dropdown
$eventsSql = "SELECT event_id, event_title, event_date, location FROM events 
              WHERE event_type = 'upcoming' AND event_date >= CURDATE() 
              ORDER BY event_date ASC";
$events = $conn->query($eventsSql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Contact - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* =============================================
        CONTACT PAGE MODERN UI/UX
        ============================================= */
        
        /* Hero Section */
        .contact-hero {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 40%, var(--navy-light) 100%);
            color: var(--white);
            padding: 60px 50px;
            border-radius: var(--border-radius-lg);
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
        }

        .contact-hero::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulseGlow 8s ease-in-out infinite;
        }

        .contact-hero::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulseGlow 10s ease-in-out infinite reverse;
        }

        @keyframes pulseGlow {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.2); opacity: 1; }
        }

        .contact-hero h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 12px;
            position: relative;
            letter-spacing: -1px;
        }

        .contact-hero h1 span {
            color: var(--gold);
            position: relative;
        }

        .contact-hero h1 span::after {
            content: '';
            position: absolute;
            bottom: 4px;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gold-gradient);
            border-radius: 2px;
            opacity: 0.5;
        }

        .contact-hero p {
            font-size: 1.15rem;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
            position: relative;
            line-height: 1.8;
        }

        .contact-hero .hero-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 30px;
            position: relative;
            flex-wrap: wrap;
        }

        .contact-hero .hero-stats .stat-item {
            text-align: center;
        }

        .contact-hero .hero-stats .stat-item .number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--gold);
            display: block;
        }

        .contact-hero .hero-stats .stat-item .label {
            font-size: 0.8rem;
            opacity: 0.7;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Alert Messages */
        .alert {
            padding: 16px 24px;
            border-radius: var(--border-radius);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 500;
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert i {
            font-size: 1.3rem;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .alert-success i {
            color: #10b981;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .alert-danger i {
            color: #dc2626;
        }

        /* =============================================
        CONTACT GRID
        ============================================= */
        .contact-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 35px;
            margin-top: 10px;
        }

        /* Contact Form Container */
        .contact-form-container {
            background: var(--white);
            padding: 40px 35px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid rgba(0, 0, 0, 0.04);
            transition: var(--transition);
        }

        .contact-form-container:hover {
            box-shadow: var(--shadow-lg);
        }

        .contact-form-container .form-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .contact-form-container .form-header i {
            color: var(--gold);
            font-size: 1.5rem;
        }

        .contact-form-container h3 {
            color: var(--navy);
            font-size: 1.4rem;
            font-weight: 700;
        }

        .contact-form-container .form-subtitle {
            color: var(--dark-gray);
            margin-bottom: 25px;
            font-size: 0.95rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--navy);
            font-size: 0.9rem;
        }

        .form-group label .required {
            color: #dc2626;
            margin-left: 2px;
        }

        .form-group .input-wrapper {
            position: relative;
        }

        .form-group .input-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .form-group .input-wrapper textarea+i {
            top: 18px;
            transform: none;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 2px solid var(--gray);
            border-radius: var(--border-radius-sm);
            font-size: 1rem;
            transition: var(--transition);
            font-family: var(--font-primary, 'Inter', sans-serif);
            background: var(--white);
            color: var(--text-color);
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--gold);
            outline: none;
            box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.12);
        }

        .form-group input:focus + i,
        .form-group textarea:focus + i {
            color: var(--gold);
        }

        .form-group input.error,
        .form-group textarea.error {
            border-color: #dc2626;
        }

        .form-group textarea {
            min-height: 130px;
            resize: vertical;
            padding-top: 14px;
        }

        .form-group .form-error {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 4px;
            display: block;
        }

        /* Form Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 34px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font-primary, 'Inter', sans-serif);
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
            background: var(--gold-gradient);
            color: var(--navy-dark);
            box-shadow: 0 4px 15px rgba(201, 168, 76, 0.35);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(201, 168, 76, 0.45);
            color: var(--navy-dark);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.35);
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(16, 185, 129, 0.45);
            color: white;
        }

        .btn-block {
            display: flex;
            width: 100%;
            justify-content: center;
        }

        /* =============================================
        CONTACT INFO BOX
        ============================================= */
        .contact-info-box {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 100%);
            color: var(--white);
            padding: 40px 35px;
            border-radius: var(--border-radius-lg);
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .contact-info-box::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -30%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .contact-info-box h3 {
            color: var(--gold);
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .contact-info-box > p {
            opacity: 0.8;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }

        .contact-info-box .info-item {
            display: flex;
            gap: 15px;
            margin-bottom: 18px;
            align-items: flex-start;
        }

        .contact-info-box .info-item .icon-box {
            width: 42px;
            height: 42px;
            min-width: 42px;
            background: rgba(201, 168, 76, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 1rem;
        }

        .contact-info-box .info-item .info-content {
            flex: 1;
        }

        .contact-info-box .info-item .info-content .label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.5;
            font-weight: 600;
        }

        .contact-info-box .info-item .info-content .value {
            font-size: 0.95rem;
            opacity: 0.92;
            line-height: 1.5;
        }

        .contact-info-box .social-section {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .contact-info-box .social-section h4 {
            color: var(--gold);
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .contact-info-box .social-links-white {
            display: flex;
            gap: 10px;
        }

        .contact-info-box .social-links-white a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            color: var(--white);
            transition: var(--transition);
            font-size: 1.1rem;
        }

        .contact-info-box .social-links-white a:hover {
            background: var(--gold-gradient);
            color: var(--navy-dark);
            transform: translateY(-4px);
        }

        /* =============================================
        REGISTRATION SECTION
        ============================================= */
        .registration-section {
            background: var(--white);
            padding: 40px 35px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            margin-top: 40px;
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .registration-section .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .registration-section .section-header i {
            color: var(--gold);
            font-size: 1.6rem;
        }

        .registration-section h2 {
            color: var(--navy);
            font-size: 1.5rem;
            font-weight: 700;
        }

        .registration-section .section-sub {
            color: var(--dark-gray);
            margin-bottom: 25px;
            font-size: 0.95rem;
        }

        .registration-grid {
            display: grid;
            grid-template-columns: 1fr 0.9fr;
            gap: 35px;
        }

        .registration-form-container {
            background: var(--light-gray);
            padding: 30px;
            border-radius: var(--border-radius);
        }

        .registration-form-container .form-group input,
        .registration-form-container .form-group select {
            padding-left: 16px;
        }

        .registration-info {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 100%);
            color: var(--white);
            padding: 30px;
            border-radius: var(--border-radius);
            position: relative;
            overflow: hidden;
        }

        .registration-info::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.06) 0%, transparent 70%);
            border-radius: 50%;
        }

        .registration-info h4 {
            color: var(--gold);
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .registration-info ul {
            list-style: none;
            padding: 0;
        }

        .registration-info ul li {
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            opacity: 0.92;
        }

        .registration-info ul li:last-child {
            border-bottom: none;
        }

        .registration-info ul li i {
            color: var(--gold);
            font-size: 0.8rem;
        }

        .registration-info .events-list {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .registration-info .events-list h4 {
            color: var(--gold);
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        .registration-info .events-list ul li {
            font-size: 0.85rem;
            padding: 6px 0;
        }

        .registration-info .events-list ul li small {
            opacity: 0.6;
            display: block;
            font-size: 0.75rem;
            margin-top: 2px;
        }

        /* =============================================
        MAP CONTAINER
        ============================================= */
        .map-container {
            margin-top: 40px;
            background: var(--white);
            padding: 25px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .map-container .map-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .map-container .map-header i {
            color: var(--gold);
            font-size: 1.4rem;
        }

        .map-container .map-header h2 {
            color: var(--navy);
            font-size: 1.3rem;
            font-weight: 700;
        }

        .map-container iframe {
            border-radius: var(--border-radius);
            width: 100%;
            height: 380px;
            border: 0;
        }

        /* =============================================
        RESPONSIVE
        ============================================= */
        @media (max-width: 992px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
            .registration-grid {
                grid-template-columns: 1fr;
            }
            .contact-hero h1 {
                font-size: 2.2rem;
            }
            .contact-hero .hero-stats {
                gap: 25px;
            }
        }

        @media (max-width: 768px) {
            .contact-hero {
                padding: 40px 25px;
            }
            .contact-hero h1 {
                font-size: 1.8rem;
            }
            .contact-hero p {
                font-size: 1rem;
            }
            .contact-hero .hero-stats .stat-item .number {
                font-size: 1.5rem;
            }
            .contact-form-container {
                padding: 25px 20px;
            }
            .contact-info-box {
                padding: 30px 25px;
            }
            .registration-section {
                padding: 25px 20px;
            }
            .registration-form-container {
                padding: 20px;
            }
            .map-container {
                padding: 18px;
            }
            .map-container iframe {
                height: 250px;
            }
            .contact-info-box .info-item {
                gap: 12px;
            }
        }

        @media (max-width: 480px) {
            .contact-hero {
                padding: 30px 18px;
                border-radius: var(--border-radius);
            }
            .contact-hero h1 {
                font-size: 1.5rem;
            }
            .contact-hero p {
                font-size: 0.9rem;
            }
            .contact-hero .hero-stats {
                gap: 15px;
                flex-direction: column;
            }
            .contact-hero .hero-stats .stat-item .number {
                font-size: 1.3rem;
            }
            .contact-form-container {
                padding: 20px 15px;
            }
            .contact-info-box {
                padding: 25px 18px;
            }
            .contact-info-box .info-item .icon-box {
                width: 34px;
                height: 34px;
                min-width: 34px;
                font-size: 0.8rem;
            }
            .registration-section {
                padding: 20px 15px;
            }
            .registration-section h2 {
                font-size: 1.2rem;
            }
            .registration-form-container {
                padding: 15px;
            }
            .registration-info {
                padding: 20px;
            }
            .btn {
                padding: 12px 24px;
                font-size: 0.85rem;
            }
            .map-container iframe {
                height: 200px;
            }
            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 10px 14px 10px 38px;
                font-size: 0.9rem;
            }
            .form-group .input-wrapper i {
                left: 12px;
                font-size: 0.85rem;
            }
        }

        /* =============================================
        ANIMATIONS
        ============================================= */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 0.6s ease forwards;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-up:nth-child(1) { animation-delay: 0.1s; }
        .fade-up:nth-child(2) { animation-delay: 0.2s; }
        .fade-up:nth-child(3) { animation-delay: 0.3s; }
        .fade-up:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body data-page="contact">
    <!-- =============================================
    HEADER
    ============================================= -->
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logo.jpg" alt="EASTCSO Logo">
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
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="leaders.php">Leaders</a></li>
                    <li><a href="event.php">Events</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php" class="active">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- =============================================
    MAIN CONTENT
    ============================================= -->
    <main>
        <!-- Hero Section -->
        <div class="contact-hero">
            <h1>Contact <span>Us</span></h1>
            <p>Get in touch with EASTCSO. We're here to help and answer your questions.</p>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="number">24/7</span>
                    <span class="label">Support</span>
                </div>
                <div class="stat-item">
                    <span class="number">100%</span>
                    <span class="label">Response Rate</span>
                </div>
                <div class="stat-item">
                    <span class="number">24h</span>
                    <span class="label">Avg. Response</span>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> fade-up">
                <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- =============================================
        CONTACT GRID
        ============================================= -->
        <div class="contact-grid fade-up">
            <!-- Contact Form -->
            <div class="contact-form-container">
                <div class="form-header">
                    <i class="fas fa-envelope"></i>
                    <h3>Send Us a Message</h3>
                </div>
                <p class="form-subtitle">Fill out the form below and we'll get back to you as soon as possible.</p>

                <form method="POST" action="" id="contactForm">
                    <input type="hidden" name="action" value="contact">
                    
                    <div class="form-group">
                        <label for="full_name">Full Name <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required>
                            <i class="fas fa-user"></i>
                        </div>
                        <span class="form-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                            <i class="fas fa-envelope"></i>
                        </div>
                        <span class="form-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <input type="text" id="subject" name="subject" placeholder="Enter message subject" required>
                            <i class="fas fa-tag"></i>
                        </div>
                        <span class="form-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="message">Message <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>
                            <i class="fas fa-pencil-alt"></i>
                        </div>
                        <span class="form-error"></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="contact-info-box">
                <h3><i class="fas fa-address-card"></i> Get in Touch</h3>
                <p>We'd love to hear from you! Here's how you can reach us:</p>

                <div class="info-item">
                    <div class="icon-box"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-content">
                        <span class="label">Office Location</span>
                        <div class="value">EASTC Student Affairs Building, Room 102<br>Dar es Salaam, Tanzania</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-box"><i class="fas fa-phone"></i></div>
                    <div class="info-content">
                        <span class="label">Phone</span>
                        <div class="value">+255 22 123 4567</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-box"><i class="fas fa-envelope"></i></div>
                    <div class="info-content">
                        <span class="label">Email</span>
                        <div class="value">eastcso@eastc.ac.tz</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-box"><i class="fas fa-clock"></i></div>
                    <div class="info-content">
                        <span class="label">Office Hours</span>
                        <div class="value">Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 9:00 AM - 1:00 PM</div>
                    </div>
                </div>

                <div class="social-section">
                    <h4>Follow Us</h4>
                    <div class="social-links-white">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- =============================================
        EVENT REGISTRATION SECTION
        ============================================= -->
        <div class="registration-section fade-up">
            <div class="section-header">
                <i class="fas fa-user-plus"></i>
                <h2>Register for Event</h2>
            </div>
            <p class="section-sub">Register for upcoming EASTCSO events and activities.</p>

            <div class="registration-grid">
                <!-- Registration Form -->
                <div class="registration-form-container">
                    <form method="POST" action="" id="registrationForm">
                        <input type="hidden" name="action" value="register">
                        
                        <div class="form-group">
                            <label for="event_id">Select Event <span class="required">*</span></label>
                            <select id="event_id" name="event_id" required>
                                <option value="">-- Select an event --</option>
                                <?php if ($events && $events->num_rows > 0): ?>
                                    <?php while ($row = $events->fetch_assoc()): ?>
                                        <option value="<?php echo $row['event_id']; ?>">
                                            <?php echo htmlspecialchars($row['event_title']); ?> 
                                            (<?php echo date('M d, Y', strtotime($row['event_date'])); ?>)
                                        </option>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <option value="">No upcoming events available</option>
                                <?php endif; ?>
                            </select>
                            <span class="form-error"></span>
                        </div>

                        <div class="form-group">
                            <label for="reg_full_name">Full Name <span class="required">*</span></label>
                            <input type="text" id="reg_full_name" name="reg_full_name" placeholder="Enter your full name" required>
                            <span class="form-error"></span>
                        </div>

                        <div class="form-group">
                            <label for="reg_email">Email Address <span class="required">*</span></label>
                            <input type="email" id="reg_email" name="reg_email" placeholder="Enter your email address" required>
                            <span class="form-error"></span>
                        </div>

                        <div class="form-group">
                            <label for="reg_phone">Phone Number</label>
                            <input type="tel" id="reg_phone" name="reg_phone" placeholder="Enter your phone number">
                            <span class="form-error"></span>
                        </div>

                        <div class="form-group">
                            <label for="reg_registration_no">Registration Number</label>
                            <input type="text" id="reg_registration_no" name="reg_registration_no" placeholder="EASTC/BDTS/26/XXXXX">
                        </div>

                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-check-circle"></i> Register Now
                        </button>
                    </form>
                </div>

                <!-- Registration Info -->
                <div class="registration-info">
                    <h4><i class="fas fa-info-circle"></i> Why Register?</h4>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Secure your spot at the event</li>
                        <li><i class="fas fa-check-circle"></i> Get event updates and reminders</li>
                        <li><i class="fas fa-check-circle"></i> Receive certificates of participation</li>
                        <li><i class="fas fa-check-circle"></i> Network with fellow students</li>
                        <li><i class="fas fa-check-circle"></i> Build your professional profile</li>
                    </ul>
                    
                    <div class="events-list">
                        <h4><i class="fas fa-clock"></i> Upcoming Events</h4>
                        <?php 
                        if ($events) {
                            $events->data_seek(0);
                        }
                        ?>
                        <ul>
                            <?php if ($events && $events->num_rows > 0): ?>
                                <?php while ($row = $events->fetch_assoc()): ?>
                                    <li>
                                        <i class="fas fa-calendar-alt"></i> 
                                        <?php echo htmlspecialchars($row['event_title']); ?>
                                        <small>
                                            <?php echo date('M d, Y', strtotime($row['event_date'])); ?> | 
                                            <?php echo htmlspecialchars($row['location']); ?>
                                        </small>
                                    </li>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <li>No upcoming events</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- =============================================
        GOOGLE MAPS
        ============================================= -->
        <div class="map-container fade-up">
            <div class="map-header">
                <i class="fas fa-map"></i>
                <h2>Find Us</h2>
            </div>
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.5!2d39.25!3d-6.8!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4e8e2e6d5e2f%3A0x2e2e2e2e2e2e2e2e!2sEastern%20Africa%20Statistical%20Training%20Centre!5e0!3m2!1sen!2stz!4v1700000000000" 
                allowfullscreen="" 
                loading="lazy"
                title="EASTC Campus Location">
            </iframe>
        </div>
    </main>

    <!-- =============================================
    FOOTER
    ============================================= -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>EASTCSO</h4>
                <p>Eastern Africa Statistical Training Centre Student Organization</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="leaders.php">Leaders</a></li>
                    <li><a href="event.php">Events</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact</a></li>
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
            <p>&copy; <?php echo date('Y'); ?> <span>EASTCSO</span>. All rights reserved.</p>
        </div>
    </footer>

    <!-- =============================================
    JAVASCRIPT
    ============================================= -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // =============================================
        // Mobile Menu Toggle
        // =============================================
        const menuToggle = document.querySelector('.menu-toggle');
        const navMenu = document.querySelector('.nav-menu');
        if (menuToggle && navMenu) {
            menuToggle.addEventListener('click', function() {
                this.classList.toggle('active');
                navMenu.classList.toggle('active');
            });
        }

        // Close menu on link click (mobile)
        document.querySelectorAll('.nav-menu a').forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                menuToggle.classList.remove('active');
            });
        });

        // =============================================
        // CONTACT FORM VALIDATION
        // =============================================
        const contactForm = document.getElementById('contactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                let isValid = true;
                const fields = [
                    { id: 'full_name', label: 'Full name' },
                    { id: 'email', label: 'Email address' },
                    { id: 'subject', label: 'Subject' },
                    { id: 'message', label: 'Message' }
                ];

                fields.forEach(field => {
                    const input = document.getElementById(field.id);
                    const errorEl = input.parentElement.parentElement.querySelector('.form-error');
                    if (input && errorEl) {
                        if (!input.value.trim()) {
                            input.classList.add('error');
                            errorEl.textContent = field.label + ' is required';
                            isValid = false;
                        } else {
                            input.classList.remove('error');
                            errorEl.textContent = '';
                        }
                    }
                });

                // Email validation
                const emailInput = document.getElementById('email');
                const emailError = emailInput.parentElement.parentElement.querySelector('.form-error');
                if (emailInput && emailInput.value.trim() && !emailInput.value.includes('@')) {
                    emailInput.classList.add('error');
                    emailError.textContent = 'Please enter a valid email address';
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    // Scroll to first error
                    const firstError = document.querySelector('.form-group .error');
                    if (firstError) {
                        firstError.focus();
                    }
                }
            });

            // Real-time validation on blur
            contactForm.querySelectorAll('input, textarea').forEach(input => {
                input.addEventListener('blur', function() {
                    const errorEl = this.parentElement.parentElement.querySelector('.form-error');
                    if (this.hasAttribute('required') && !this.value.trim()) {
                        this.classList.add('error');
                        if (errorEl) errorEl.textContent = 'This field is required';
                    } else if (this.id === 'email' && this.value.trim() && !this.value.includes('@')) {
                        this.classList.add('error');
                        if (errorEl) errorEl.textContent = 'Please enter a valid email address';
                    } else {
                        this.classList.remove('error');
                        if (errorEl) errorEl.textContent = '';
                    }
                });
            });
        }

        // =============================================
        // REGISTRATION FORM VALIDATION
        // =============================================
        const regForm = document.getElementById('registrationForm');
        if (regForm) {
            regForm.addEventListener('submit', function(e) {
                let isValid = true;
                const eventSelect = document.getElementById('event_id');
                const fullName = document.getElementById('reg_full_name');
                const email = document.getElementById('reg_email');

                [eventSelect, fullName, email].forEach(field => {
                    if (field) {
                        const errorEl = field.parentElement.querySelector('.form-error');
                        if (!field.value.trim()) {
                            field.classList.add('error');
                            if (errorEl) errorEl.textContent = 'This field is required';
                            isValid = false;
                        } else {
                            field.classList.remove('error');
                            if (errorEl) errorEl.textContent = '';
                        }
                    }
                });

                // Email validation
                if (email && email.value.trim() && !email.value.includes('@')) {
                    email.classList.add('error');
                    const errorEl = email.parentElement.querySelector('.form-error');
                    if (errorEl) errorEl.textContent = 'Please enter a valid email address';
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    const firstError = regForm.querySelector('.form-group .error');
                    if (firstError) {
                        firstError.focus();
                    }
                }
            });
        }
    });
    </script>
</body>
</html>