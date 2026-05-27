-- ============================================
-- PORTFOLIO SYSTEM DATABASE
-- Modern IT Freelancer Portfolio
-- ============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS portfolio_system;
USE portfolio_system;

-- ============================================
-- TABLE: admin_users (Admin accounts)
-- ============================================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin account
-- Username: admin
-- Password: admin123
INSERT INTO admin_users (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@portfolio.com');

-- ============================================
-- TABLE: gallery_images (Image gallery)
-- ============================================
CREATE TABLE IF NOT EXISTS gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    category VARCHAR(50),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample images
INSERT INTO gallery_images (title, description, image_path, category, display_order) VALUES 
('Project 1', 'Web development project showcasing my work.', 'Screenshot 2026-05-21 165211.png', 'Web Development', 1),
('Project 2', 'Web development project showcasing my work.', 'Screenshot 2026-05-21 165447.png', 'Web Development', 2),
('Project 3', 'Web development project showcasing my work.', 'Screenshot 2026-05-22 110505.png', 'Web Development', 3);

-- ============================================
-- TABLE: gallery_videos (Video gallery)
-- ============================================
CREATE TABLE IF NOT EXISTS gallery_videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    video_path VARCHAR(255) NOT NULL,
    video_type ENUM('upload', 'youtube', 'facebook') DEFAULT 'upload',
    thumbnail VARCHAR(255),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample videos
INSERT INTO gallery_videos (title, description, video_path, video_type, display_order) VALUES 
('Video 1', 'Video documentation of my project work.', 'VID_20260525_222616_Vlog.mp4', 'upload', 1),
('Video 2', 'Video demonstration of my project work.', 'VID_20260527_222658.mp4', 'upload', 2);

-- ============================================
-- TABLE: messages (Contact messages)
-- ============================================
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE: services (Services offered)
-- ============================================
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    display_order INT DEFAULT 0
);

-- Insert default services
INSERT INTO services (title, description, icon, display_order) VALUES 
('Hardware Installation', 'Professional hardware installation and setup for computers and devices.', 'fa-tools', 1),
('PC Troubleshooting', 'Expert diagnostics and repair for desktop and laptop systems.', 'fa-laptop', 2),
('Web Development', 'Custom website and web application development.', 'fa-code', 3),
('ESP32 / Arduino Projects', 'IoT and embedded systems development.', 'fa-microchip', 4),
('Automation Systems', 'Home and business automation solutions.', 'fa-home', 5),
('Software Installation', 'Professional software installation and configuration.', 'fa-download', 6),
('Database Systems', 'Database design and management solutions.', 'fa-database', 7);

-- ============================================
-- End of Database Schema
-- ============================================
