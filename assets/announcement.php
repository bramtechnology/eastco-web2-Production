<?php
// =============================================
// EASTCSO Announcements - Database Connected
// =============================================

require_once '../admin/includes/config.php';

$conn = getDBConnection();

// Fetch all announcements
$announcementsSql = "SELECT * FROM announcements WHERE is_active = 1 ORDER BY 
    CASE priority 
        WHEN 'urgent' THEN 1 
        WHEN 'high' THEN 2 
        WHEN 'medium' THEN 3 
        WHEN 'low' THEN 4 
    END, 
    created_at DESC";
$announcements = $conn->query($announcementsSql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Announcements - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* =============================================
        ANNOUNCEMENTS PAGE SPECIFIC STYLES
        ============================================= */
        .announcements-hero {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-light));
            color: var(--white);
            padding: 45px 40px;
            border-radius: var(--border-radius-lg);
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .announcements-hero::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.12), transparent 70%);
            border-radius: 50%;
        }

        .announcements-hero h1 {
            font-size: 2.6rem;
            font-weight: 800;
            margin-bottom: 8px;
            position: relative;
        }

        .announcements-hero h1 span {
            color: var(--gold);
        }

        .announcements-hero p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
        }

        .announcements-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 10px;
        }

        .announcement-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 28px 30px;
            box-shadow: var(--shadow-sm);
            border-left: 5px solid var(--gold);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .announcement-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(to left, rgba(201, 168, 76, 0.04), transparent);
            transition: var(--transition);
        }

        .announcement-card:hover::before {
            width: 100%;
        }

        .announcement-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }

        .announcement-card.priority-urgent {
            border-left-color: #dc2626;
            background: linear-gradient(to right, #fef2f2, var(--white));
        }

        .announcement-card.priority-high {
            border-left-color: #f59e0b;
            background: linear-gradient(to right, #fffbeb, var(--white));
        }

        .announcement-card.priority-medium {
            border-left-color: #3b82f6;
            background: linear-gradient(to right, #eff6ff, var(--white));
        }

        .announcement-card.priority-low {
            border-left-color: #10b981;
            background: linear-gradient(to right, #ecfdf5, var(--white));
        }

        .announcement-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .announcement-header h3 {
            color: var(--navy);
            font-size: 1.15rem;
            font-weight: 700;
            flex: 1;
        }

        .priority-badge {
            padding: 4px 16px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            flex-shrink: 0;
        }

        .priority-badge.urgent {
            background: #fee2e2;
            color: #991b1b;
        }

        .priority-badge.high {
            background: #fef3c7;
            color: #92400e;
        }

        .priority-badge.medium {
            background: #dbeafe;
            color: #1e40af;
        }

        .priority-badge.low {
            background: #d1fae5;
            color: #065f46;
        }

        .announcement-card p {
            color: var(--dark-gray);
            margin-bottom: 14px;
            font-size: 0.95rem;
            line-height: 1.8;
        }

        .announcement-footer {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--dark-gray);
            border-top: 1px solid var(--gray);
            padding-top: 12px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .announcement-footer i {
            color: var(--gold);
            margin-right: 4px;
        }

        /* No Data */
        .no-data {
            text-align: center;
            padding: 60px 30px;
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
        }

        .no-data i {
            font-size: 3.5rem;
            color: var(--gray);
            margin-bottom: 15px;
            display: block;
        }

        .no-data h3 {
            color: var(--navy);
            margin-bottom: 8px;
        }

        .no-data p {
            color: var(--dark-gray);
        }

        /* =============================================
        RESPONSIVE
        ============================================= */
        @media (max-width: 768px) {
            .announcements-hero {
                padding: 35px 20px;
            }
            .announcements-hero h1 {
                font-size: 2rem;
            }
            .announcement-card {
                padding: 20px;
            }
            .announcement-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .announcements-hero h1 {
                font-size: 1.5rem;
            }
            .announcements-hero p {
                font-size: 0.95rem;
            }
            .announcement-card {
                padding: 16px;
            }
            .announcement-header h3 {
                font-size: 1rem;
            }
            .announcement-card p {
                font-size: 0.85rem;
            }
            .announcement-footer {
                flex-direction: column;
                gap: 4px;
            }
        }
    </style>
</head>
<body data-page="announcements">
    <!-- Header -->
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
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="announcements-hero">
            <h1><span>Announcements</span></h1>
            <p>Stay informed with the latest news and updates from EASTCSO.</p>
        </div>

        <div class="announcements-container">
            <?php if ($announcements && $announcements->num_rows > 0): ?>
                <?php while ($row = $announcements->fetch_assoc()): ?>
                    <div class="announcement-card priority-<?php echo htmlspecialchars($row['priority']); ?>">
                        <div class="announcement-header">
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <span class="priority-badge <?php echo htmlspecialchars($row['priority']); ?>">
                                <i class="fas <?php echo $row['priority'] === 'urgent' ? 'fa-exclamation-circle' : ($row['priority'] === 'high' ? 'fa-arrow-up' : ($row['priority'] === 'medium' ? 'fa-minus' : 'fa-arrow-down')); ?>"></i>
                                <?php echo ucfirst(htmlspecialchars($row['priority'])); ?>
                            </span>
                        </div>
                        <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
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
                <div class="no-data">
                    <i class="fas fa-bullhorn"></i>
                    <h3>No Announcements Found</h3>
                    <p>Check back later for updates and announcements.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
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

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile Menu Toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const navMenu = document.querySelector('.nav-menu');
        if (menuToggle && navMenu) {
            menuToggle.addEventListener('click', function() {
                this.classList.toggle('active');
                navMenu.classList.toggle('active');
            });
        }

        // Close menu on link click
        document.querySelectorAll('.nav-menu a').forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                menuToggle.classList.remove('active');
            });
        });
    });
    </script>
</body>
</html>