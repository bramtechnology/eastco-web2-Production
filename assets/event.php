<?php
// =============================================
// EASTCSO Events - Database Connected
// =============================================

require_once '../admin/includes/config.php';

$conn = getDBConnection();

// Fetch all events
$eventsSql = "SELECT * FROM events ORDER BY 
    CASE 
        WHEN event_type = 'upcoming' AND event_date >= CURDATE() THEN 1 
        WHEN event_type = 'ongoing' THEN 2 
        ELSE 3 
    END, 
    event_date ASC";
$events = $conn->query($eventsSql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Events - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* =============================================
        EVENTS PAGE SPECIFIC STYLES
        ============================================= */
        .events-hero {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-light));
            color: var(--white);
            padding: 45px 40px;
            border-radius: var(--border-radius-lg);
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .events-hero::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.12), transparent 70%);
            border-radius: 50%;
        }

        .events-hero h1 {
            font-size: 2.6rem;
            font-weight: 800;
            margin-bottom: 8px;
            position: relative;
        }

        .events-hero h1 span {
            color: var(--gold);
        }

        .events-hero p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
        }

        .events-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 20px;
        }

        .event-item {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 28px 30px;
            box-shadow: var(--shadow-sm);
            border-left: 5px solid var(--navy);
            transition: var(--transition);
        }

        .event-item:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }

        .event-item.upcoming {
            border-left-color: var(--gold);
            background: linear-gradient(to right, rgba(201, 168, 76, 0.04), var(--white));
        }

        .event-item.past {
            border-left-color: var(--dark-gray);
            opacity: 0.75;
        }

        .event-item.ongoing {
            border-left-color: #10b981;
            background: linear-gradient(to right, rgba(16, 185, 129, 0.04), var(--white));
        }

        .event-item-date {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-weight: 500;
            color: var(--dark-gray);
            flex-wrap: wrap;
            gap: 8px;
        }

        .event-item-date .date-display {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .event-item-date .date-display i {
            color: var(--gold);
        }

        .event-type-badge {
            padding: 4px 16px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .event-type-badge.upcoming {
            background: #d1fae5;
            color: #065f46;
        }

        .event-type-badge.past {
            background: #f3f4f6;
            color: #6b7280;
        }

        .event-type-badge.ongoing {
            background: #dbeafe;
            color: #1e40af;
        }

        .event-item h3 {
            color: var(--navy);
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .event-item .description {
            color: var(--dark-gray);
            margin-bottom: 14px;
            line-height: 1.8;
        }

        .event-meta {
            display: flex;
            gap: 25px;
            font-size: 0.9rem;
            color: var(--dark-gray);
            flex-wrap: wrap;
        }

        .event-meta i {
            color: var(--gold);
            margin-right: 6px;
            width: 18px;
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
            .events-hero {
                padding: 35px 20px;
            }
            .events-hero h1 {
                font-size: 2rem;
            }
            .event-item {
                padding: 20px;
            }
            .event-item-date {
                flex-direction: column;
                align-items: flex-start;
            }
            .event-meta {
                gap: 12px;
            }
        }

        @media (max-width: 480px) {
            .events-hero h1 {
                font-size: 1.5rem;
            }
            .events-hero p {
                font-size: 0.95rem;
            }
            .event-item {
                padding: 16px;
            }
            .event-item h3 {
                font-size: 1rem;
            }
            .event-meta {
                flex-direction: column;
                gap: 6px;
            }
        }
    </style>
</head>
<body data-page="events">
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
                    <li><a href="event.php" class="active">Events</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="events-hero">
            <h1>Events &amp; <span>Activities</span></h1>
            <p>Stay updated with all EASTCSO events, workshops, and activities throughout the year.</p>
        </div>

        <div class="events-container">
            <?php if ($events && $events->num_rows > 0): ?>
                <?php while ($row = $events->fetch_assoc()): 
                    $isUpcoming = $row['event_type'] === 'upcoming' || strtotime($row['event_date']) >= time();
                    $eventType = $isUpcoming ? 'upcoming' : $row['event_type'];
                    $eventDate = new DateTime($row['event_date']);
                ?>
                    <div class="event-item <?php echo $eventType; ?>">
                        <div class="event-item-date">
                            <span class="date-display">
                                <i class="fas fa-calendar-alt"></i> 
                                <?php echo $eventDate->format('l, F j, Y'); ?>
                            </span>
                            <span class="event-type-badge <?php echo $eventType; ?>">
                                <i class="fas <?php echo $eventType === 'upcoming' ? 'fa-clock' : ($eventType === 'ongoing' ? 'fa-play' : 'fa-check'); ?>"></i>
                                <?php echo ucfirst($eventType); ?>
                            </span>
                        </div>
                        <h3><?php echo htmlspecialchars($row['event_title']); ?></h3>
                        <?php if ($row['event_description']): ?>
                            <p class="description"><?php echo htmlspecialchars($row['event_description']); ?></p>
                        <?php endif; ?>
                        <div class="event-meta">
                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($row['location']); ?></span>
                            <?php if ($row['event_time']): ?>
                                <span><i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($row['event_time'])); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-calendar-alt"></i>
                    <h3>No Events Found</h3>
                    <p>Check back later for upcoming events and activities.</p>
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