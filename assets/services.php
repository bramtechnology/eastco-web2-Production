<?php
// =============================================
// EASTCSO Services - Database Connected
// =============================================

require_once '../admin/includes/config.php';

$conn = getDBConnection();

// Fetch services from database
$servicesSql = "SELECT * FROM services WHERE is_active = 1 ORDER BY service_name ASC";
$services = $conn->query($servicesSql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Services - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* =============================================
        SERVICES PAGE SPECIFIC STYLES
        ============================================= */
        .services-hero {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-light));
            color: var(--white);
            padding: 45px 40px;
            border-radius: var(--border-radius-lg);
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .services-hero::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.12), transparent 70%);
            border-radius: 50%;
        }

        .services-hero h1 {
            font-size: 2.6rem;
            font-weight: 800;
            margin-bottom: 8px;
            position: relative;
        }

        .services-hero h1 span {
            color: var(--gold);
        }

        .services-hero p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 25px;
            margin-top: 10px;
        }

        .service-card {
            background: var(--white);
            border-radius: var(--border-radius-lg);
            padding: 35px 25px 30px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.04);
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gold-gradient);
            transform: scaleX(0);
            transition: var(--transition);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-6px);
        }

        .service-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--navy), var(--navy-light));
            color: var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 1.8rem;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(26, 42, 74, 0.15);
        }

        .service-card:hover .service-icon {
            transform: scale(1.1) rotate(-5deg);
            box-shadow: 0 8px 30px rgba(201, 168, 76, 0.25);
        }

        .service-card h3 {
            color: var(--navy);
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .service-card p {
            color: var(--dark-gray);
            font-size: 0.9rem;
            line-height: 1.7;
        }

        /* Info Section */
        .info-section {
            background: var(--white);
            padding: 35px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            margin-top: 40px;
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .info-section h2 {
            color: var(--navy);
            font-size: 1.4rem;
            margin-bottom: 20px;
        }

        .info-section h2 i {
            color: var(--gold);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .info-item {
            padding: 20px;
            background: var(--light-gray);
            border-radius: var(--border-radius);
            text-align: center;
            transition: var(--transition);
        }

        .info-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .info-item i {
            color: var(--gold);
            font-size: 1.8rem;
            margin-bottom: 10px;
            display: block;
        }

        .info-item h4 {
            color: var(--navy);
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .info-item p {
            font-size: 0.85rem;
            color: var(--dark-gray);
            line-height: 1.6;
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
            .services-hero {
                padding: 35px 20px;
            }
            .services-hero h1 {
                font-size: 2rem;
            }
            .services-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 20px;
            }
            .info-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .services-hero h1 {
                font-size: 1.5rem;
            }
            .services-hero p {
                font-size: 0.95rem;
            }
            .services-grid {
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }
            .service-card {
                padding: 25px 15px 20px;
            }
            .service-icon {
                width: 55px;
                height: 55px;
                font-size: 1.4rem;
            }
            .service-card h3 {
                font-size: 0.9rem;
            }
            .service-card p {
                font-size: 0.8rem;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .info-section {
                padding: 20px;
            }
        }
    </style>
</head>
<body data-page="services">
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
                    <li><a href="services.php" class="active">Services</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="services-hero">
            <h1>Student <span>Services</span></h1>
            <p>Discover the range of services and support available to EASTC students through EASTCSO.</p>
        </div>

        <div class="services-grid">
            <?php if ($services && $services->num_rows > 0): ?>
                <?php while ($row = $services->fetch_assoc()): ?>
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas <?php echo htmlspecialchars($row['icon_class'] ?? 'fa-star'); ?>"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($row['service_name']); ?></h3>
                        <p><?php echo htmlspecialchars($row['service_description']); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-concierge-bell"></i>
                    <h3>No Services Found</h3>
                    <p>Check back later for available student services.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- How to Access Services -->
        <div class="info-section">
            <h2><i class="fas fa-info-circle"></i> How to Access Services</h2>
            <div class="info-grid">
                <div class="info-item">
                    <i class="fas fa-user-circle"></i>
                    <h4>Visit the EASTCSO Office</h4>
                    <p>Located at the EASTC Student Affairs Building, Room 102</p>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <h4>Email Us</h4>
                    <p>Send your inquiries to eastcso@eastc.ac.tz</p>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <h4>Call Us</h4>
                    <p>Reach us during office hours at +255 22 123 4567</p>
                </div>
                <div class="info-item">
                    <i class="fas fa-calendar-check"></i>
                    <h4>Book an Appointment</h4>
                    <p>Schedule a consultation through our office</p>
                </div>
            </div>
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