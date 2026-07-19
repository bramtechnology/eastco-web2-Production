<?php
// =============================================
// EASTCSO Gallery - Database Connected
// =============================================

require_once '../admin/includes/config.php';

$conn = getDBConnection();

// Fetch gallery images from database
$gallerySql = "SELECT * FROM gallery ORDER BY created_at DESC";
$galleryImages = $conn->query($gallerySql);

// Get categories for filter
$categoriesSql = "SELECT DISTINCT category FROM gallery WHERE category IS NOT NULL AND category != '' ORDER BY category";
$categoriesResult = $conn->query($categoriesSql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASTCSO Gallery - Eastern Africa Statistical Training Centre Student Organization</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* =============================================
        GALLERY PAGE SPECIFIC STYLES
        ============================================= */
        .gallery-hero {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-light));
            color: var(--white);
            padding: 45px 40px;
            border-radius: var(--border-radius-lg);
            margin-bottom: 35px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .gallery-hero::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.12), transparent 70%);
            border-radius: 50%;
        }

        .gallery-hero h1 {
            font-size: 2.6rem;
            font-weight: 800;
            margin-bottom: 8px;
            position: relative;
        }

        .gallery-hero h1 span {
            color: var(--gold);
        }

        .gallery-hero p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
        }

        /* Gallery Filters */
        .gallery-filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
            justify-content: center;
        }

        .filter-btn {
            padding: 8px 24px;
            border: 2px solid var(--navy);
            background: transparent;
            color: var(--navy);
            border-radius: 50px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-size: 0.85rem;
            font-family: var(--font-primary);
        }

        .filter-btn:hover {
            background: var(--navy);
            color: var(--white);
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: var(--gold-gradient);
            border-color: var(--gold);
            color: var(--navy-dark);
        }

        /* Gallery Grid */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            cursor: pointer;
            aspect-ratio: 1;
            background: var(--light-gray);
            transition: var(--transition);
        }

        .gallery-item:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-6px);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .gallery-item-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(26, 42, 74, 0.85));
            color: var(--white);
            padding: 25px 20px 20px;
            transform: translateY(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-item:hover .gallery-item-overlay {
            transform: translateY(0);
        }

        .gallery-item-overlay h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .gallery-item-overlay .category-tag {
            display: inline-block;
            padding: 2px 14px;
            background: var(--gold-gradient);
            color: var(--navy-dark);
            border-radius: 50px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .gallery-item-overlay .view-btn {
            position: absolute;
            top: -45px;
            right: 15px;
            background: var(--gold-gradient);
            color: var(--navy-dark);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            opacity: 0;
            transform: scale(0.8);
        }

        .gallery-item:hover .view-btn {
            opacity: 1;
            transform: scale(1);
        }

        .gallery-item-overlay .view-btn:hover {
            transform: scale(1.1) rotate(90deg);
        }

        /* Lightbox */
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.92);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .lightbox-content {
            max-width: 90%;
            max-height: 85vh;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .lightbox-content img {
            width: 100%;
            height: 100%;
            max-height: 75vh;
            object-fit: contain;
            border-radius: var(--border-radius);
            animation: zoomIn 0.4s ease;
        }

        @keyframes zoomIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .lightbox-close {
            position: absolute;
            top: -55px;
            right: 0;
            background: none;
            border: none;
            color: var(--white);
            font-size: 2.5rem;
            cursor: pointer;
            transition: var(--transition);
            padding: 5px 15px;
            opacity: 0.7;
        }

        .lightbox-close:hover {
            opacity: 1;
            transform: rotate(90deg);
        }

        .lightbox-title {
            color: var(--white);
            text-align: center;
            margin-top: 15px;
            font-size: 1.1rem;
        }

        .lightbox-category {
            display: inline-block;
            padding: 3px 15px;
            background: var(--gold-gradient);
            color: var(--navy-dark);
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 8px;
        }

        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: var(--white);
            font-size: 1.8rem;
            padding: 15px 22px;
            cursor: pointer;
            border-radius: 50%;
            transition: var(--transition);
            backdrop-filter: blur(5px);
        }

        .lightbox-nav:hover {
            background: var(--gold);
            color: var(--navy-dark);
        }

        .lightbox-nav.prev { left: -80px; }
        .lightbox-nav.next { right: -80px; }

        .lightbox-counter {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
            text-align: center;
            margin-top: 10px;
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
            .gallery-hero {
                padding: 35px 20px;
            }
            .gallery-hero h1 {
                font-size: 2rem;
            }
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 15px;
            }
            .lightbox-nav.prev { left: 10px; }
            .lightbox-nav.next { right: 10px; }
            .lightbox-nav {
                padding: 12px 16px;
                font-size: 1.2rem;
            }
        }

        @media (max-width: 480px) {
            .gallery-hero h1 {
                font-size: 1.5rem;
            }
            .gallery-hero p {
                font-size: 0.95rem;
            }
            .gallery-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
            .gallery-item-overlay {
                padding: 15px;
            }
            .gallery-item-overlay h3 {
                font-size: 0.85rem;
            }
            .gallery-item-overlay .view-btn {
                width: 32px;
                height: 32px;
                font-size: 0.8rem;
                top: -38px;
                right: 10px;
            }
            .lightbox-nav {
                padding: 10px 14px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body data-page="gallery">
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
                    <li><a href="gallery.php" class="active">Gallery</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="gallery-hero">
            <h1>📸 <span>Gallery</span></h1>
            <p>Browse through photos and memories from EASTCSO events, activities, and campus life.</p>
        </div>

        <!-- Category Filters -->
        <div class="gallery-filters">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php if ($categoriesResult && $categoriesResult->num_rows > 0): ?>
                <?php while ($cat = $categoriesResult->fetch_assoc()): ?>
                    <button class="filter-btn" data-filter="<?php echo htmlspecialchars($cat['category']); ?>">
                        <?php echo ucfirst(htmlspecialchars($cat['category'])); ?>
                    </button>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

        <!-- Gallery Grid -->
        <div id="gallery-container" class="gallery-grid">
            <?php if ($galleryImages && $galleryImages->num_rows > 0): ?>
                <?php 
                $images = [];
                while ($row = $galleryImages->fetch_assoc()) {
                    $images[] = $row;
                }
                ?>
                <?php foreach ($images as $index => $row): ?>
                    <div class="gallery-item" data-category="<?php echo htmlspecialchars($row['category'] ?? 'general'); ?>" 
                         data-index="<?php echo $index; ?>">
                        <?php 
                        $imagePath = $row['image_path'];
                        if (empty($imagePath)) {
                            $imagePath = 'images/placeholder.jpg';
                        } else if (strpos($imagePath, 'assets/') === 0) {
                            $imagePath = '../' . $imagePath;
                        } else if (strpos($imagePath, 'images/') === 0) {
                            $imagePath = '../' . $imagePath;
                        } else {
                            $imagePath = '../assets/images/gallery/' . $imagePath;
                        }
                        if (!file_exists($imagePath) && !file_exists(str_replace('../', '', $imagePath))) {
                            $imagePath = 'images/placeholder.jpg';
                        }
                        ?>
                        <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                             alt="<?php echo htmlspecialchars($row['alt_text'] ?? $row['image_title']); ?>"
                             loading="lazy"
                             onerror="this.src='images/placeholder.jpg'">
                        <div class="gallery-item-overlay">
                            <button class="view-btn" onclick="openLightbox(<?php echo $index; ?>)">
                                <i class="fas fa-search-plus"></i>
                            </button>
                            <h3><?php echo htmlspecialchars($row['image_title']); ?></h3>
                            <?php if ($row['category']): ?>
                                <span class="category-tag"><?php echo htmlspecialchars($row['category']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-images"></i>
                    <h3>No Images Found</h3>
                    <p>Check back later for photos from EASTCSO events and activities.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Lightbox -->
        <div id="lightbox" class="lightbox" onclick="closeLightbox()">
            <div class="lightbox-content" onclick="event.stopPropagation();">
                <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
                <button class="lightbox-nav prev" onclick="changeLightboxSlide(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <img id="lightbox-image" src="" alt="Gallery Image">
                <button class="lightbox-nav next" onclick="changeLightboxSlide(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <div id="lightbox-title" class="lightbox-title"></div>
                <div id="lightbox-category" class="lightbox-category"></div>
                <div id="lightbox-counter" class="lightbox-counter"></div>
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

    <!-- JavaScript -->
    <script>
    // =============================================
    // Gallery Data from PHP
    // =============================================
    const galleryData = <?php 
        $data = [];
        if ($galleryImages && $galleryImages->num_rows > 0) {
            $galleryImages->data_seek(0);
            while ($row = $galleryImages->fetch_assoc()) {
                $imagePath = $row['image_path'];
                if (empty($imagePath)) {
                    $imagePath = 'images/placeholder.jpg';
                } else if (strpos($imagePath, 'assets/') === 0) {
                    $imagePath = '../' . $imagePath;
                } else if (strpos($imagePath, 'images/') === 0) {
                    $imagePath = '../' . $imagePath;
                } else {
                    $imagePath = '../assets/images/gallery/' . $imagePath;
                }
                $data[] = [
                    'id' => $row['gallery_id'],
                    'title' => $row['image_title'],
                    'path' => $imagePath,
                    'alt' => $row['alt_text'] ?? $row['image_title'],
                    'category' => $row['category'] ?? 'General'
                ];
            }
        }
        echo json_encode($data);
    ?>;

    let currentSlide = 0;
    let filteredData = [...galleryData];

    // =============================================
    // Lightbox Functions
    // =============================================
    function openLightbox(index) {
        if (!filteredData.length) return;
        currentSlide = index;
        updateLightbox();
        document.getElementById('lightbox').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    function changeLightboxSlide(direction) {
        currentSlide += direction;
        if (currentSlide < 0) currentSlide = filteredData.length - 1;
        if (currentSlide >= filteredData.length) currentSlide = 0;
        updateLightbox();
    }

    function updateLightbox() {
        const item = filteredData[currentSlide];
        if (!item) return;
        
        document.getElementById('lightbox-image').src = item.path;
        document.getElementById('lightbox-image').alt = item.alt;
        document.getElementById('lightbox-title').textContent = item.title;
        document.getElementById('lightbox-category').textContent = item.category;
        document.getElementById('lightbox-counter').textContent = 
            `${currentSlide + 1} / ${filteredData.length}`;
    }

    // =============================================
    // Category Filter
    // =============================================
    document.querySelectorAll('.filter-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(function(b) {
                b.classList.remove('active');
            });
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            
            const items = document.querySelectorAll('.gallery-item');
            items.forEach(function(item) {
                const category = item.dataset.category;
                if (filter === 'all' || category === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            filteredData = galleryData.filter(function(item) {
                return filter === 'all' || item.category.toLowerCase() === filter.toLowerCase();
            });
            
            currentSlide = 0;
            if (filteredData.length > 0) {
                updateLightbox();
            }
        });
    });

    // =============================================
    // Keyboard Navigation
    // =============================================
    document.addEventListener('keydown', function(e) {
        const lightbox = document.getElementById('lightbox');
        if (lightbox.style.display === 'flex') {
            if (e.key === 'ArrowLeft') changeLightboxSlide(-1);
            if (e.key === 'ArrowRight') changeLightboxSlide(1);
            if (e.key === 'Escape') closeLightbox();
        }
    });

    // =============================================
    // Mobile Menu Toggle
    // =============================================
    document.addEventListener('DOMContentLoaded', function() {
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