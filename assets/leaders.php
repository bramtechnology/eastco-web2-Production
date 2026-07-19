<?php
// =============================================
// EASTCSO Leaders - Database Connected
// =============================================

require_once '../admin/includes/config.php';

$conn = getDBConnection();

// Fetch leaders from database
$leadersSql = "SELECT * FROM leaders WHERE is_active = 1 ORDER BY order_priority ASC";
$leaders = $conn->query($leadersSql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Leaders - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* =============================================
        LEADERS PAGE SPECIFIC STYLES
        ============================================= */
        .leaders-hero {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-light));
            color: var(--white);
            padding: 45px 40px;
            border-radius: var(--border-radius-lg);
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .leaders-hero::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.12), transparent 70%);
            border-radius: 50%;
        }

        .leaders-hero h1 {
            font-size: 2.6rem;
            font-weight: 800;
            margin-bottom: 8px;
            position: relative;
        }

        .leaders-hero h1 span {
            color: var(--gold);
        }

        .leaders-hero p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
        }

        .leaders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .leader-card {
            background: var(--white);
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .leader-card:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-8px);
        }

        .leader-image {
            width: 100%;
            height: 250px;
            overflow: hidden;
            background: var(--light-gray);
            position: relative;
        }

        .leader-image::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(transparent, rgba(26, 42, 74, 0.4));
        }

        .leader-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .leader-card:hover .leader-image img {
            transform: scale(1.05);
        }

        .leader-info {
            padding: 25px 20px 20px;
            position: relative;
            background: var(--white);
        }

        .leader-info .badge-role {
            display: inline-block;
            padding: 4px 16px;
            background: var(--gold-gradient);
            color: var(--navy-dark);
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .leader-info h3 {
            color: var(--navy);
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .leader-info h4 {
            color: var(--gold-dark);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .leader-info p {
            color: var(--dark-gray);
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .leader-contact {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .leader-contact a {
            color: var(--navy);
            font-size: 1rem;
            padding: 8px 12px;
            border-radius: 50%;
            background: var(--light-gray);
            transition: var(--transition);
        }

        .leader-contact a:hover {
            background: var(--gold);
            color: var(--white);
            transform: translateY(-3px);
        }

        /* No Data */
        .no-data {
            grid-column: 1 / -1;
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
            .leaders-hero {
                padding: 35px 20px;
            }
            .leaders-hero h1 {
                font-size: 2rem;
            }
            .leaders-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
                gap: 20px;
            }
            .leader-image {
                height: 200px;
            }
        }

        @media (max-width: 480px) {
            .leaders-hero h1 {
                font-size: 1.5rem;
            }
            .leaders-hero p {
                font-size: 0.95rem;
            }
            .leaders-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .leader-image {
                height: 220px;
            }
        }
    </style>
</head>
<body data-page="leaders">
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
                    <li><a href="leaders.php" class="active">Leaders</a></li>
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
        <div class="leaders-hero">
            <h1>Our <span>Leadership Team</span></h1>
            <p>Meet the dedicated leaders of EASTCSO who work tirelessly to represent and serve the student community.</p>
        </div>

        <div class="leaders-grid">
            <?php if ($leaders && $leaders->num_rows > 0): ?>
                <?php while ($row = $leaders->fetch_assoc()): ?>
                    <div class="leader-card">
                        <div class="leader-image">
                            <?php 
                            $imgPath = $row['profile_image'];
                            if (empty($imgPath)) {
                                $imgPath = 'images/default-avatar.jpg';
                            } else if (strpos($imgPath, 'assets/') === 0) {
                                $imgPath = '../' . $imgPath;
                            } else if (strpos($imgPath, 'images/') === 0) {
                                $imgPath = '../' . $imgPath;
                            } else {
                                $imgPath = '../assets/images/leaders/' . $imgPath;
                            }
                            if (!file_exists($imgPath) && !file_exists(str_replace('../', '', $imgPath))) {
                                $imgPath = 'images/default-avatar.jpg';
                            }
                            ?>
                            <img src="<?php echo htmlspecialchars($imgPath); ?>" 
                                 alt="<?php echo htmlspecialchars($row['full_name']); ?>"
                                 onerror="this.src='images/default-avatar.jpg'">
                        </div>
                        <div class="leader-info">
                            <span class="badge-role"><?php echo htmlspecialchars($row['position']); ?></span>
                            <h3><?php echo htmlspecialchars($row['full_name']); ?></h3>
                            <?php if ($row['bio']): ?>
                                <p><?php echo htmlspecialchars($row['bio']); ?></p>
                            <?php endif; ?>
                            <div class="leader-contact">
                                <?php if ($row['email']): ?>
                                    <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" title="Email">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($row['phone']): ?>
                                    <a href="tel:<?php echo htmlspecialchars($row['phone']); ?>" title="Phone">
                                        <i class="fas fa-phone"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-users"></i>
                    <h3>No Leaders Found</h3>
                    <p>Check back later for updated leadership information.</p>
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