-- =============================================
-- TABLE: admin_users (Admin Users)
-- =============================================
CREATE TABLE admin_users (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'admin', 'editor') DEFAULT 'editor',
    is_active BOOLEAN DEFAULT TRUE,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: admin_logs (Admin Activity Logs)
-- =============================================
CREATE TABLE admin_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin_users(admin_id) ON DELETE SET NULL
);

-- =============================================
-- TABLE: leaders (Leadership Team)
-- =============================================
CREATE TABLE leaders (
    leader_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    bio TEXT,
    email VARCHAR(100),
    phone VARCHAR(20),
    profile_image VARCHAR(500),
    order_priority INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: services (Student Services)
-- =============================================
CREATE TABLE services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100) NOT NULL,
    service_description TEXT NOT NULL,
    icon_class VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: events (Events Management)
-- =============================================
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_title VARCHAR(200) NOT NULL,
    event_description TEXT,
    event_date DATE NOT NULL,
    event_time TIME,
    location VARCHAR(200) NOT NULL,
    event_type ENUM('past', 'upcoming', 'ongoing') DEFAULT 'upcoming',
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: announcements (Announcements)
-- =============================================
CREATE TABLE announcements (
    announcement_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    is_active BOOLEAN DEFAULT TRUE,
    expiry_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: gallery (Image Gallery)
-- =============================================
CREATE TABLE gallery (
    gallery_id INT AUTO_INCREMENT PRIMARY KEY,
    image_title VARCHAR(200) NOT NULL,
    image_path VARCHAR(500) NOT NULL,
    alt_text VARCHAR(200),
    category VARCHAR(50),
    event_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE SET NULL
);

-- =============================================
-- TABLE: contacts (Contact Form Messages)
-- =============================================
CREATE TABLE contacts (
    contact_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE: event_registrations (Event Registrations)
-- =============================================
CREATE TABLE event_registrations (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    registration_no VARCHAR(50),
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE
);

-- =============================================
-- =============================================
-- SAMPLE DATA INSERTION
-- =============================================
INSERT INTO `admin_users` (`admin_id`, `username`, `email`, `password`, `full_name`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@eastcso.com', '$2y$10$BddbQIBcOJd0sELApQBgi.drdKx2VPdO2i296fZfdLD89OTlacl9K', 'System Administrator', 'admin', 1, NULL, '2026-06-24 13:54:13', '2026-06-24 14:03:21');

-- Insert Leaders
INSERT INTO leaders (full_name, position, bio, email, order_priority) VALUES
('Dr. John M. Kihwelo', 'Principal - EASTC', 'Dr. Kihwelo is the Principal of the Eastern Africa Statistical Training Centre with over 20 years of experience in statistics and higher education administration.', 'principal@eastc.ac.tz', 1),
('Prof. Sarah E. Ngalomba', 'Deputy Principal - Academics', 'Prof. Ngalomba oversees all academic affairs at EASTC and is a renowned researcher in statistical methodologies.', 'dpa@eastc.ac.tz', 2),
('Dr. Abdul R. Juma', 'Head - Department of Statistics', 'Dr. Juma leads the Department of Statistics and coordinates all statistical training programs at EASTC.', 'hod.stats@eastc.ac.tz', 3);

-- Insert Services
INSERT INTO services (service_name, service_description, icon_class) VALUES
('Academic Advising', 'Professional academic guidance and course selection support for all students.', 'fa-graduation-cap'),
('Career Services', 'Career counseling, job placement assistance, and internship coordination services.', 'fa-briefcase'),
('Student Counseling', 'Confidential counseling services for personal, academic, and career-related matters.', 'fa-heart'),
('Library Services', 'Access to comprehensive statistical resources, research databases, and study spaces.', 'fa-book'),
('IT Support', 'Technical support for students including computer lab access and online learning platforms.', 'fa-laptop');

-- Insert Events
INSERT INTO events (event_title, event_description, event_date, event_time, location, event_type) VALUES
('EASTCSO Annual General Meeting 2026', 'The Annual General Meeting of the Eastern Africa Statistical Training Centre Student Organization.', '2026-07-15', '09:00:00', 'EASTC Main Hall', 'upcoming'),
('Statistical Research Symposium', 'Annual symposium showcasing student research projects and statistical innovations.', '2026-06-30', '10:00:00', 'Conference Room A', 'upcoming'),
('Career Development Workshop', 'Workshop on career development skills for statisticians and data scientists.', '2026-06-10', '14:00:00', 'EASTC Computer Lab', 'past'),
('EASTCSO Sports Week 2026', 'Week-long sports activities and competitions for EASTC students.', '2026-05-20', '08:00:00', 'EASTC Sports Ground', 'past');

-- Insert Announcements
INSERT INTO announcements (title, content, priority, is_active) VALUES
('Registration for New Academic Year', 'Registration for the 2026/2027 academic year is now open. All students are required to register by July 31, 2026.', 'high', TRUE),
('EASTCSO Leadership Applications', 'Applications for EASTCSO leadership positions for the 2026/2027 term are now being accepted. Deadline: July 5, 2026.', 'urgent', TRUE),
('Library Extended Hours', 'The library will be open from 7:00 AM to 10:00 PM during exam period. Extended hours begin June 1, 2026.', 'medium', TRUE),
('New Course Offerings', 'EASTC is proud to announce new courses in Data Science and Machine Learning starting August 2026.', 'high', TRUE);

-- Insert Gallery Images
INSERT INTO gallery (image_title, image_path, alt_text, category) VALUES
('EASTC Campus Main Building', 'assets/images/gallery/campus1.jpg', 'EASTC Main Building', 'campus'),
('EASTCSO Leadership Team 2026', 'assets/images/gallery/leaders2026.jpg', 'EASTCSO Leadership Team', 'leaders'),
('Statistical Research Symposium 2026', 'assets/images/gallery/symposium2026.jpg', 'Research Symposium', 'events'),
('Sports Week 2026 Opening Ceremony', 'assets/images/gallery/sports2026.jpg', 'Sports Week', 'events'),
('EASTC Computer Lab', 'assets/images/gallery/lab.jpg', 'Computer Lab', 'campus');

-- Insert Sample Event Registration
INSERT INTO event_registrations (event_id, full_name, email, phone, registration_no, status) VALUES
(1, 'John Student', 'john@student.eastc.ac.tz', '+255 712 345 678', 'EASTC/BDTS/26/00001', 'confirmed');

-- =============================================
-- VERIFY ALL TABLES
-- =============================================
-- Show all tables
SHOW TABLES;

-- Check admin_users
SELECT * FROM admin_users;

-- Check leaders count
SELECT COUNT(*) as total_leaders FROM leaders;

-- Check services count
SELECT COUNT(*) as total_services FROM services;

-- Check events count
SELECT COUNT(*) as total_events FROM events;

-- Check announcements count
SELECT COUNT(*) as total_announcements FROM announcements;

-- Check gallery count
SELECT COUNT(*) as total_gallery FROM gallery;
