<?php
// =============================================
// EASTCSO About - Database Connected
// =============================================

require_once '../admin/includes/config.php';

$conn = getDBConnection();
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO About - Eastern Africa Statistical Training Centre Students Organization</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* =============================================
        ABOUT PAGE SPECIFIC STYLES
        ============================================= */
        .about-hero {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-light));
            color: var(--white);
            padding: 50px 40px;
            border-radius: var(--border-radius-lg);
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .about-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.15), transparent 70%);
            border-radius: 50%;
        }

        .about-hero h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 10px;
            position: relative;
        }

        .about-hero h1 span {
            color: var(--gold);
        }

        .about-hero p {
            font-size: 1.15rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }

        .about-section {
            background: var(--white);
            padding: 35px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .about-section h2 {
            color: var(--navy);
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .about-section .motto {
            color: var(--gold-dark);
            font-style: italic;
            font-size: 1.2rem;
            margin-bottom: 25px;
            padding: 10px 20px;
            background: rgba(201, 168, 76, 0.08);
            border-radius: var(--border-radius-sm);
            border-left: 4px solid var(--gold);
        }

        .about-section .motto i {
            color: var(--gold);
            margin-right: 8px;
        }

        /* Leadership Grid */
        .leadership-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 20px;
        }

        .leader-category {
            background: var(--light-gray);
            padding: 25px;
            border-radius: var(--border-radius);
            border-left: 4px solid var(--gold);
            transition: var(--transition);
        }

        .leader-category:hover {
            box-shadow: var(--shadow);
            transform: translateY(-2px);
        }

        .leader-category h3 {
            color: var(--navy);
            font-size: 1.1rem;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--gold);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .leader-category h3 i {
            color: var(--gold);
        }

        .leader-item {
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        .leader-item:last-child {
            border-bottom: none;
        }

        .leader-item .name {
            font-weight: 600;
            color: var(--navy);
            font-size: 1rem;
        }

        .leader-item .role {
            font-size: 0.85rem;
            color: var(--dark-gray);
            display: block;
            margin-top: 2px;
        }

        .leader-item .responsibilities {
            font-size: 0.85rem;
            color: var(--dark-gray);
            margin-top: 5px;
            padding-left: 15px;
            border-left: 2px solid var(--gold);
        }

        .leader-item .badge {
            background: var(--gold-gradient);
            color: var(--navy-dark);
            padding: 2px 12px;
            border-radius: 50px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
            margin-top: 4px;
            letter-spacing: 0.5px;
        }

        /* Ministries */
        .ministries-section {
            margin-top: 30px;
        }

        .ministries-section h3 {
            color: var(--navy);
            font-size: 1.3rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ministries-section h3 i {
            color: var(--gold);
        }

        .ministry-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 10px;
        }

        .ministry-item {
            background: var(--white);
            padding: 15px 18px;
            border-radius: var(--border-radius-sm);
            border-left: 3px solid var(--gold);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .ministry-item:hover {
            box-shadow: var(--shadow);
            transform: translateX(4px);
        }

        .ministry-item .ministry-name {
            font-weight: 600;
            color: var(--navy);
            font-size: 0.9rem;
        }

        .ministry-item .ministry-officials {
            font-size: 0.8rem;
            color: var(--dark-gray);
            margin-top: 4px;
        }

        .ministry-item .ministry-officials i {
            color: var(--gold);
            width: 16px;
        }

        /* Overview Box */
        .overview-box {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy));
            color: var(--white);
            padding: 30px;
            border-radius: var(--border-radius);
            margin-top: 30px;
            border-left: 4px solid var(--gold);
        }

        .overview-box h4 {
            color: var(--gold);
            font-size: 1.2rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .overview-box p {
            font-size: 0.95rem;
            line-height: 1.8;
            opacity: 0.92;
        }

        /* Functions Grid */
        .functions-section {
            margin-top: 30px;
        }

        .functions-section h4 {
            color: var(--navy);
            font-size: 1.2rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .functions-section h4 i {
            color: var(--gold);
        }

        .functions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 10px;
        }

        .function-item {
            background: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            border-bottom: 4px solid var(--gold);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .function-item:hover {
            box-shadow: var(--shadow);
            transform: translateY(-3px);
        }

        .function-item h5 {
            color: var(--navy);
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .function-item h5 i {
            color: var(--gold);
        }

        .function-item p {
            color: var(--dark-gray);
            font-size: 0.85rem;
            line-height: 1.7;
        }

        /* =============================================
        RESPONSIVE
        ============================================= */
        @media (max-width: 992px) {
            .leadership-grid {
                grid-template-columns: 1fr;
            }
            .ministry-grid {
                grid-template-columns: 1fr;
            }
            .functions-grid {
                grid-template-columns: 1fr;
            }
            .about-hero h1 {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 768px) {
            .about-hero {
                padding: 35px 20px;
            }
            .about-hero h1 {
                font-size: 1.8rem;
            }
            .about-section {
                padding: 25px;
            }
            .leader-category {
                padding: 18px;
            }
            .ministry-grid {
                grid-template-columns: 1fr;
            }
            .functions-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .about-hero h1 {
                font-size: 1.4rem;
            }
            .about-hero p {
                font-size: 0.95rem;
            }
            .about-section {
                padding: 18px;
            }
            .leader-category {
                padding: 15px;
            }
            .overview-box {
                padding: 20px;
            }
        }
    </style>
</head>
<body data-page="about">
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
                    <li><a href="about.php" class="active">About</a></li>
                    <li><a href="leaders.php">Leaders</a></li>
                    <li><a href="event.php">Events</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- =============================================
    MAIN CONTENT
    ============================================= -->
    <main>
        <!-- Hero Section -->
        <div class="about-hero">
            <h1>About <span>EASTCSO</span></h1>
            <p>Eastern Africa Statistical Training Centre Students Organization</p>
        </div>

        <!-- About Section -->
        <div class="about-section">
            <h2><i class="fas fa-users" style="color: var(--gold);"></i> EASTCSO</h2>
            <p class="motto"><i class="fas fa-quote-left"></i> "Serving students through Students"</p>

            <!-- Leadership Grid -->
            <div class="leadership-grid">
                <!-- President -->
                <div class="leader-category">
                    <h3><i class="fas fa-star"></i> The President</h3>
                    <div class="leader-item">
                        <div class="name">Mario Macha</div>
                        <div class="role">President</div>
                        <span class="badge">Top Student Leader</span>
                        <div class="responsibilities">
                            <i class="fas fa-tasks" style="color:var(--gold);"></i> 
                            Gives welcome messages, leads celebrations, and represents students officially.
                        </div>
                    </div>
                </div>

                <!-- Executive Pillars -->
                <div class="leader-category">
                    <h3><i class="fas fa-crown"></i> Executive Pillars</h3>
                    <div class="leader-item">
                        <div class="name">Nesta Msola</div>
                        <div class="role">Vice President</div>
                        <div class="responsibilities">
                            <i class="fas fa-tasks" style="color:var(--gold);"></i> 
                            Works with the President to organize activities and run the Student Baraza/meetings.
                        </div>
                    </div>
                    <div class="leader-item">
                        <div class="name">Tumaini Hosea</div>
                        <div class="role">Prime Minister</div>
                    </div>
                    <div class="leader-item">
                        <div class="name">Steven Ladislaus</div>
                        <div class="role">Chief Secretary</div>
                    </div>
                </div>
            </div>

            <!-- Ministries -->
            <div class="ministries-section">
                <h3><i class="fas fa-building"></i> Official Government Ministries</h3>
                <p style="color: var(--dark-gray); font-size: 0.95rem; margin-bottom: 15px;">
                    The following ministries operate under the executive leadership to handle specific areas of student welfare, events, and communication:
                </p>
                <div class="ministry-grid">
                    <div class="ministry-item">
                        <div class="ministry-name">Ministry for President's Office</div>
                        <div class="ministry-officials">
                            <i class="fas fa-user"></i> Minister: Brighton John<br>
                            <i class="fas fa-user"></i> Deputy Minister: Herieth Onesmo
                        </div>
                    </div>
                    <div class="ministry-item">
                        <div class="ministry-name">Ministry for Constitution, Justice and Legal Affairs</div>
                        <div class="ministry-officials">
                            <i class="fas fa-user"></i> Minister: Anuwary Mwitike<br>
                            <i class="fas fa-user"></i> Secretary: Asha Abdallah
                        </div>
                    </div>
                    <div class="ministry-item">
                        <div class="ministry-name">Ministry for Finance and Planning</div>
                        <div class="ministry-officials">
                            <i class="fas fa-user"></i> Minister: Fadhili Jefta<br>
                            <i class="fas fa-user"></i> Secretary: Caroline Victor
                        </div>
                    </div>
                    <div class="ministry-item">
                        <div class="ministry-name">Ministry for Health and Social Welfare</div>
                        <div class="ministry-officials">
                            <i class="fas fa-user"></i> Minister: Khadija Tafawa<br>
                            <i class="fas fa-user"></i> Deputy Minister: Bright Mtui
                        </div>
                    </div>
                    <div class="ministry-item">
                        <div class="ministry-name">Ministry for Foreign Affairs</div>
                        <div class="ministry-officials">
                            <i class="fas fa-user"></i> Minister: Victoria Kasapila<br>
                            <i class="fas fa-user"></i> Secretary: Zainab Ali
                        </div>
                    </div>
                    <div class="ministry-item">
                        <div class="ministry-name">Ministry for Sports and Entertainments</div>
                        <div class="ministry-officials">
                            <i class="fas fa-user"></i> Minister: Ahmad Kirusha<br>
                            <i class="fas fa-user"></i> Secretary: Selemani Maulidi
                        </div>
                    </div>
                    <div class="ministry-item">
                        <div class="ministry-name">Ministry for Education and Statistics</div>
                        <div class="ministry-officials">
                            <i class="fas fa-user"></i> Minister: Benson Mushi<br>
                            <i class="fas fa-user"></i> Deputy Minister: Stephano Kalolo<br>
                            <i class="fas fa-user"></i> Secretary: Revocatus Wilson
                        </div>
                    </div>
                    <div class="ministry-item">
                        <div class="ministry-name">Ministry for Home Affairs</div>
                        <div class="ministry-officials">
                            <i class="fas fa-user"></i> Minister: Flavian Mapunda<br>
                            <i class="fas fa-user"></i> Secretary: Ally
                        </div>
                    </div>
                    <div class="ministry-item">
                        <div class="ministry-name">Ministry for Transport and Communication</div>
                        <div class="ministry-officials">
                            <i class="fas fa-user"></i> Minister: Jamali Charles<br>
                            <i class="fas fa-user"></i> Secretary: Leonard Damas
                        </div>
                    </div>
                </div>
            </div>

            <!-- Overview -->
            <div class="overview-box">
                <h4><i class="fas fa-info-circle"></i> Overview</h4>
                <p>
                    EASTCSO is the official student government at the Eastern Africa Statistical Training Centre (EASTC). 
                    The leadership acts as the primary bridge between the student body and the college management, 
                    handling welfare, events, and communication. The organization is designed to represent students 
                    in official college activities and advocate for their needs.
                </p>
            </div>

            <!-- Core Functions -->
            <div class="functions-section">
                <h4><i class="fas fa-tasks"></i> Core Functions and Activities</h4>
                <p style="color: var(--dark-gray); font-size: 0.95rem; margin-bottom: 15px;">
                    EASTCSO operates across several key areas to support the student experience:
                </p>
                <div class="functions-grid">
                    <div class="function-item">
                        <h5><i class="fas fa-graduation-cap"></i> Academic & Welcome Activities</h5>
                        <p>
                            The leadership sets the tone for the academic year by providing welcome back messages 
                            for new semesters to motivate students. They also actively promote academic programs, 
                            such as postgraduate courses, ensuring students are informed about further educational opportunities.
                        </p>
                    </div>
                    <div class="function-item">
                        <h5><i class="fas fa-heart"></i> Student Welfare & Culture</h5>
                        <p>
                            The organization builds community by celebrating major cultural and religious events, 
                            recognizing diversity through occasions like International Women's Day and Eid-Al-Adha.
                        </p>
                    </div>
                    <div class="function-item">
                        <h5><i class="fas fa-users"></i> The Student Baraza</h5>
                        <p>
                            A central component of student welfare is the "Student Baraza". This is an official 
                            student assembly run by the President, Vice President, and their team. During these 
                            meetings, student issues are raised, discussed, and practical solutions are planned.
                        </p>
                    </div>
                    <div class="function-item">
                        <h5><i class="fas fa-globe"></i> External Representation & Development</h5>
                        <p>
                            EASTCSO represents EASTC externally, serving as the voice of the students to the college 
                            administration. They facilitate professional development by organizing public lectures, 
                            bringing in speakers from Tanzania, South Africa, the UK, and UNECA.
                        </p>
                    </div>
                </div>
            </div>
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
                <p style="font-size:0.85rem; opacity:0.7; margin-top:5px;">"Serving students through Students"</p>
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
            <p>&copy; <?php echo date('Y'); ?> <span>EASTCSO</span>. All rights reserved. | Motto: "Serving students through Students"</p>
        </div>
    </footer>

    <!-- =============================================
    JAVASCRIPT
    ============================================= -->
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

        // Close menu on link click (mobile)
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