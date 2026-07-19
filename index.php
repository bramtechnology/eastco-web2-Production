<?php
// =============================================
// EASTCSO Homepage - Database Connected
// =============================================

require_once 'admin/includes/config.php';

$conn = getDBConnection();

// Fetch active announcements
$announcementsSql = "SELECT * FROM announcements WHERE is_active = 1 ORDER BY 
    CASE priority 
        WHEN 'urgent' THEN 1 
        WHEN 'high' THEN 2 
        WHEN 'medium' THEN 3 
        WHEN 'low' THEN 4 
    END, 
    created_at DESC LIMIT 5";
$announcements = $conn->query($announcementsSql);

// Fetch upcoming events
$eventsSql = "SELECT * FROM events WHERE event_type = 'upcoming' AND event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3";
$upcomingEvents = $conn->query($eventsSql);

// Fetch gallery images for slider
$gallerySql = "SELECT * FROM gallery ORDER BY created_at DESC LIMIT 5";
$galleryImages = $conn->query($gallerySql);

// Fetch leaders count
$leadersCount = $conn->query("SELECT COUNT(*) as count FROM leaders WHERE is_active = 1")->fetch_assoc()['count'] ?? 0;

// Fetch services count
$servicesCount = $conn->query("SELECT COUNT(*) as count FROM services WHERE is_active = 1")->fetch_assoc()['count'] ?? 0;

// Fetch events count
$eventsCount = $upcomingEvents->num_rows ?? 0;

// Fetch announcements count
$announcementsCount = $announcements->num_rows ?? 0;
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO - Eastern Africa Statistical Training Centre Student Organization</title>
    
    <!-- =============================================
    FAVICON - TAB ICON
    ============================================= -->
    <!-- Primary Favicon - SVG (Modern browsers) -->
    <link rel="icon" type="image/x-icon" href="assets/images/logo.jpg">

    <!-- PNG Favicon - 32x32 -->
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/logo.png">
    
    <!-- PNG Favicon - 16x16 -->
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">
    
    <!-- Apple Touch Icon (iOS) -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
    
    <!-- ICO Favicon (Old browsers) -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- Browser Tab Color -->
    <meta name="msapplication-TileColor" content="#1a2a4a">
    <meta name="theme-color" content="#1a2a4a">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* =============================================
        GLOBAL RESET & BASE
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
        NAVIGATION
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
        HERO + SLIDER FLEX WRAPPER
        ============================================= */
        .hero-slider-flex {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            gap: 30px;
            margin-bottom: 30px;
            width: 100%;
        }

        .hero-slider-flex .hero {
            flex: 1 1 420px;
            margin-bottom: 0;
        }

        .hero-slider-flex .slider-container {
            flex: 1 1 420px;
            margin-bottom: 0;
        }

        /* =============================================
        HERO SECTION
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
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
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

        /* =============================================
        STATS SECTION - CENTERED
        ============================================= */
        .stats-section {
            display: flex;
            justify-content: center;
            width: 100%;
            margin-bottom: 30px;
            padding: 0 20px;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            max-width: 900px;
            width: 100%;
        }

        .stat-box {
            background: var(--white);
            padding: 25px 20px;
            text-align: center;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .stat-box:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .stat-box .icon {
            font-size: 2.2rem;
            color: var(--gold);
            margin-bottom: 8px;
        }

        .stat-box .number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--navy);
        }

        .stat-box .label {
            font-size: 0.85rem;
            color: var(--dark-gray);
            margin-top: 4px;
        }

        /* =============================================
        SLIDER STYLES
        ============================================= */
        .slider-container {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
            border-radius: var(--border-radius);
            margin-bottom: 30px;
        }

        .slider-track {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .slider-slide {
            min-width: 100%;
            height: 100%;
            position: relative;
            flex-shrink: 0;
        }

        .slider-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .slider-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 40px;
            background: linear-gradient(transparent, rgba(26, 42, 74, 0.85));
            color: white;
        }

        .slider-overlay h3 {
            font-size: 1.8rem;
            margin-bottom: 10px;
            animation: slideUp 0.8s ease;
        }

        .slider-overlay p {
            font-size: 1rem;
            opacity: 0.9;
            max-width: 600px;
            animation: slideUp 0.8s ease 0.2s both;
        }

        .slider-overlay .slider-category {
            display: inline-block;
            padding: 4px 12px;
            background: var(--gold);
            color: var(--navy);
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 10px;
            animation: slideUp 0.8s ease 0.1s both;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            border: none;
            color: white;
            font-size: 1.5rem;
            padding: 15px 20px;
            cursor: pointer;
            border-radius: 50%;
            transition: var(--transition);
            z-index: 10;
        }

        .slider-btn:hover {
            background: var(--gold);
            transform: translateY(-50%) scale(1.1);
        }

        .slider-btn.prev { left: 20px; }
        .slider-btn.next { right: 20px; }

        .slider-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }

        .slider-dot.active {
            background: var(--gold);
            transform: scale(1.2);
        }

        .slider-dot:hover {
            background: var(--gold);
        }

        /* =============================================
        GRID LAYOUT
        ============================================= */
        .grid-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 0;
            width: 100%;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .section-title {
            font-size: 1.8rem;
            color: var(--navy);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--gold);
            display: inline-block;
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

        .announcement-card.priority-urgent { border-left-color: #e53e3e; }
        .announcement-card.priority-high { border-left-color: #ed8936; }
        .announcement-card.priority-medium { border-left-color: #ecc94b; }
        .announcement-card.priority-low { border-left-color: #48bb78; }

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

        /* =============================================
        BUTTONS
        ============================================= */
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
            text-decoration: none;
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

        .btn-navy {
            background: var(--navy);
            color: var(--white);
        }

        .btn-navy:hover {
            background: var(--navy-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 42, 74, 0.4);
            color: var(--white);
        }

        /* =============================================
        NO DATA
        ============================================= */
        .no-data {
            text-align: center;
            padding: 40px;
            color: var(--dark-gray);
            background: var(--white);
            border-radius: var(--border-radius);
        }

        /* =============================================
        FOOTER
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
        RESPONSIVE
        ============================================= */
        @media (max-width: 992px) {
            .grid-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .hero-slider-flex {
                flex-direction: column;
            }

            .hero-slider-flex .hero,
            .hero-slider-flex .slider-container {
                flex: 1 1 100%;
            }
        }

        @media (max-width: 768px) {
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

            .hero {
                padding: 40px 20px;
            }

            .hero h2 {
                font-size: 1.6rem;
            }

            .slider-container {
                height: 300px;
            }

            .slider-overlay {
                padding: 20px;
            }

            .slider-overlay h3 {
                font-size: 1.2rem;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                max-width: 500px;
            }

            .stat-box {
                padding: 20px 15px;
            }

            .stat-box .number {
                font-size: 2rem;
            }

            .footer-container {
                grid-template-columns: 1fr 1fr;
            }
        }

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

            .slider-container {
                height: 250px;
            }

            .slider-overlay h3 {
                font-size: 1rem;
            }

            .slider-overlay p {
                font-size: 0.85rem;
            }

            .slider-btn {
                padding: 10px 14px;
                font-size: 1rem;
            }

            .stats-container {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                max-width: 100%;
            }

            .stat-box {
                padding: 15px 10px;
            }

            .stat-box .number {
                font-size: 1.6rem;
            }

            .stat-box .label {
                font-size: 0.75rem;
            }

            .stat-box .icon {
                font-size: 1.6rem;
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

            .grid-container {
                padding: 0;
            }

            .footer-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body data-page="index">

    <!-- =============================================
    HEADER
    ============================================= -->
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="assets/images/logo.jpg" alt="EASTCSO Logo" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2260%22 height=%2260%22%3E%3Crect width=%2260%22 height=%2260%22 fill=%22%231a2a4a%22/%3E%3Ctext x=%2230%22 y=%2238%22 font-size=%2230%22 text-anchor=%22middle%22 fill=%22%23c9a84c%22 font-weight=%22bold%22%3EE%3C/text%3E%3C/svg%3E'">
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
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="assets/about.php">About</a></li>
                    <li><a href="assets/leaders.php">Leaders</a></li>
                    <li><a href="assets/event.php">Events</a></li>
                    <li><a href="assets/services.php">Services</a></li>
                    <li><a href="assets/gallery.php">Gallery</a></li>
                    <li><a href="assets/contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- =============================================
    MAIN CONTENT
    ============================================= -->
    <main>

        <!-- =============================================
        HERO + IMAGE SLIDER (FLEXBOX ROW)
        ============================================= -->
        <div class="hero-slider-flex full-width">

            <!-- HERO SECTION -->
            <section class="hero">
                <h2>Welcome to <span>EASTCSO</span></h2>
                <p>Eastern Africa Statistical Training Centre Student Organization - Empowering future statisticians and data scientists through excellence, leadership, and community.</p>
                <a href="assets/about.php" class="btn btn-primary">Learn More</a>
            </section>

            <!-- IMAGE SLIDER -->
            <?php if ($galleryImages && $galleryImages->num_rows > 0): ?>
            <div class="slider-container">
                <button class="slider-btn prev" onclick="changeSlide(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <div class="slider-track" id="sliderTrack">
                    <?php
                    $slideIndex = 0;
                    while ($slide = $galleryImages->fetch_assoc()):
                        $imgPath = $slide['image_path'];
                        // Check if file exists
                        if (!file_exists($imgPath)) {
                            $imgPath = 'assets/images/placeholder.jpg';
                        }
                    ?>
                    <div class="slider-slide" data-index="<?php echo $slideIndex; ?>">
                        <img src="<?php echo htmlspecialchars($imgPath); ?>"
                             alt="<?php echo htmlspecialchars($slide['alt_text'] ?? $slide['image_title']); ?>"
                             loading="lazy">
                        <div class="slider-overlay">
                            <span class="slider-category"><?php echo htmlspecialchars($slide['category'] ?? 'Gallery'); ?></span>
                            <h3><?php echo htmlspecialchars($slide['image_title']); ?></h3>
                            <p><?php echo htmlspecialchars($slide['alt_text'] ?? ''); ?></p>
                        </div>
                    </div>
                    <?php
                    $slideIndex++;
                    endwhile;
                    ?>
                </div>

                <button class="slider-btn next" onclick="changeSlide(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <div class="slider-dots" id="sliderDots">
                    <?php for ($i = 0; $i < $slideIndex; $i++): ?>
                        <button class="slider-dot <?php echo $i === 0 ? 'active' : ''; ?>"
                                onclick="goToSlide(<?php echo $i; ?>)"></button>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>

        <!-- =============================================
        STATS SECTION - CENTERED
        ============================================= -->
        <div class="stats-section full-width">
            <div class="stats-container">
                <div class="stat-box">
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <div class="number"><?php echo $leadersCount; ?></div>
                    <div class="label">Student Leaders</div>
                </div>
                <div class="stat-box">
                    <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="number"><?php echo $eventsCount; ?></div>
                    <div class="label">Upcoming Events</div>
                </div>
                <div class="stat-box">
                    <div class="icon"><i class="fas fa-bullhorn"></i></div>
                    <div class="number"><?php echo $announcementsCount; ?></div>
                    <div class="label">Announcements</div>
                </div>
                <div class="stat-box">
                    <div class="icon"><i class="fas fa-concierge-bell"></i></div>
                    <div class="number"><?php echo $servicesCount; ?></div>
                    <div class="label">Student Services</div>
                </div>
            </div>
        </div>

        <!-- =============================================
        GRID CONTAINER: 2fr 1fr
        ============================================= -->
        <div class="grid-container">

            <!-- =============================================
            MAIN CONTENT (2fr)
            ============================================= -->
            <section class="main-content">
                <h2 class="section-title">Latest Announcements</h2>

                <div id="announcements-container">
                    <?php if ($announcements && $announcements->num_rows > 0): ?>
                        <?php while ($row = $announcements->fetch_assoc()): ?>
                            <div class="announcement-card priority-<?php echo $row['priority']; ?>">
                                <div class="announcement-header">
                                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                                    <span class="priority-badge <?php echo $row['priority']; ?>">
                                        <?php echo ucfirst($row['priority']); ?>
                                    </span>
                                </div>
                                <p><?php echo htmlspecialchars(substr($row['content'], 0, 150)) . (strlen($row['content']) > 150 ? '...' : ''); ?></p>
                                <div class="announcement-footer">
                                    <span class="announcement-date">
                                        <i class="fas fa-clock"></i>
                                        <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                    </span>
                                    <?php if ($row['expiry_date']): ?>
                                        <span class="expiry-date">
                                            <i class="fas fa-hourglass-end"></i>
                                            Expires: <?php echo date('M d, Y', strtotime($row['expiry_date'])); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="no-data">No announcements available.</div>
                    <?php endif; ?>
                </div>

                <div style="text-align: center; margin-top: 20px;">
                    <a href="assets/announcement.php" class="btn btn-primary">View All Announcements</a>
                </div>
            </section>

            <!-- =============================================
            SIDEBAR (1fr)
            ============================================= -->
            <aside class="sidebar">

                <h2 class="section-title">Upcoming Events</h2>

                <div id="upcoming-events">
                    <?php if ($upcomingEvents && $upcomingEvents->num_rows > 0): ?>
                        <?php while ($event = $upcomingEvents->fetch_assoc()): ?>
                            <div class="event-card">
                                <div class="event-date-badge">
                                    <span class="event-day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                                    <span class="event-month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                                </div>
                                <div class="event-info">
                                    <h4><?php echo htmlspecialchars($event['event_title']); ?></h4>
                                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></p>
                                    <?php if ($event['event_time']): ?>
                                        <p><i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="no-data">No upcoming events.</div>
                    <?php endif; ?>
                </div>

                <div style="margin-top: 15px; text-align: center;">
                    <a href="assets/event.php" class="btn btn-navy" style="display: inline-block;">View All Events</a>
                </div>

                <!-- =============================================
                QUICK LINKS
                ============================================= -->
                <div style="margin-top: 30px; background: var(--white); padding: 20px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                    <h3 style="color: var(--navy); margin-bottom: 15px;">
                        <i class="fas fa-link" style="color: var(--gold);"></i> Quick Links
                    </h3>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 10px;">
                            <a href="assets/about.php" style="color: var(--navy); display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-chevron-right" style="color: var(--gold);"></i> About EASTCSO
                            </a>
                        </li>
                        <li style="margin-bottom: 10px;">
                            <a href="assets/leaders.php" style="color: var(--navy); display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-chevron-right" style="color: var(--gold);"></i> Leadership Team
                            </a>
                        </li>
                        <li style="margin-bottom: 10px;">
                            <a href="assets/services.php" style="color: var(--navy); display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-chevron-right" style="color: var(--gold);"></i> Student Services
                            </a>
                        </li>
                        <li style="margin-bottom: 10px;">
                            <a href="assets/gallery.php" style="color: var(--navy); display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-chevron-right" style="color: var(--gold);"></i> Gallery
                            </a>
                        </li>
                        <li style="margin-bottom: 10px;">
                            <a href="assets/contact.php" style="color: var(--navy); display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-chevron-right" style="color: var(--gold);"></i> Contact Us
                            </a>
                        </li>
                    </ul>
                </div>

            </aside>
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
                <p style="margin-top: 10px; font-size: 0.85rem;">Empowering future statisticians through leadership, innovation, and community engagement.</p>
            </div>

            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="assets/about.php">About Us</a></li>
                    <li><a href="assets/leaders.php">Leaders</a></li>
                    <li><a href="assets/event.php">Events</a></li>
                    <li><a href="assets/services.php">Services</a></li>
                    <li><a href="assets/gallery.php">Gallery</a></li>
                    <li><a href="assets/contact.php">Contact</a></li>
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
            <p>&copy; <?php echo date('Y'); ?> <span>EASTCSO</span>. All rights reserved. | Designed with <i class="fas fa-heart" style="color: var(--gold);"></i> by EASTC Students</p>
        </div>
    </footer>

    <!-- =============================================
    JAVASCRIPT
    ============================================= -->
    <script>
    // =============================================
    // Image Slider
    // =============================================
    (function() {
        const track = document.getElementById('sliderTrack');
        const dots = document.querySelectorAll('.slider-dot');
        const slides = track ? track.querySelectorAll('.slider-slide') : [];
        let currentIndex = 0;
        let autoPlayInterval = null;
        const AUTO_PLAY_DELAY = 5000;

        if (slides.length === 0) return;

        window.goToSlide = function(index) {
            if (index < 0) index = slides.length - 1;
            if (index >= slides.length) index = 0;

            currentIndex = index;
            track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';

            dots.forEach(function(dot, i) {
                dot.classList.toggle('active', i === currentIndex);
            });
        };

        window.changeSlide = function(direction) {
            goToSlide(currentIndex + direction);
            resetAutoPlay();
        };

        function resetAutoPlay() {
            if (autoPlayInterval) {
                clearInterval(autoPlayInterval);
                autoPlayInterval = null;
            }
            startAutoPlay();
        }

        function startAutoPlay() {
            if (slides.length <= 1) return;
            autoPlayInterval = setInterval(function() {
                goToSlide(currentIndex + 1);
            }, AUTO_PLAY_DELAY);
        }

        function initSlider() {
            goToSlide(0);
            startAutoPlay();

            var container = document.querySelector('.slider-container');
            if (container) {
                container.addEventListener('mouseenter', function() {
                    if (autoPlayInterval) {
                        clearInterval(autoPlayInterval);
                        autoPlayInterval = null;
                    }
                });

                container.addEventListener('mouseleave', function() {
                    startAutoPlay();
                });
            }

            // Touch support for mobile
            var touchStartX = 0;
            var touchEndX = 0;

            if (track) {
                track.addEventListener('touchstart', function(e) {
                    touchStartX = e.changedTouches[0].screenX;
                }, { passive: true });

                track.addEventListener('touchend', function(e) {
                    touchEndX = e.changedTouches[0].screenX;
                    var diff = touchStartX - touchEndX;
                    if (Math.abs(diff) > 50) {
                        if (diff > 0) {
                            changeSlide(1);
                        } else {
                            changeSlide(-1);
                        }
                    }
                }, { passive: true });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initSlider);
        } else {
            initSlider();
        }
    })();

    // =============================================
    // Mobile Menu Toggle
    // =============================================
    document.addEventListener('DOMContentLoaded', function() {
        var menuToggle = document.querySelector('.menu-toggle');
        var navMenu = document.querySelector('.nav-menu');

        if (menuToggle && navMenu) {
            menuToggle.addEventListener('click', function() {
                navMenu.classList.toggle('active');
            });
        }
    });
    </script>

</body>
</html>