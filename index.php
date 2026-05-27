<?php
require_once 'config/config.php';

// Fetch services
$services = $pdo->query("SELECT * FROM services ORDER BY display_order")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Specialist - Hardware & Software Developer</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">Portfolio</a>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="videos.php">Videos</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <button class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">
                    <span class="greeting">Hello, I'm</span>
                    <span class="name">CJ Garsia</span>
                </h1>
                <h2 class="hero-subtitle">IT Specialist / Hardware & Software Developer</h2>
                <p class="hero-description">
                    Specializing in hardware projects, software development, ESP32/Arduino, web systems, 
                    troubleshooting, and automation projects. Available for freelance projects and client commissions.
                </p>
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary">
                        <i class="fas fa-handshake"></i> Hire Me
                    </a>
                    <a href="#contact" class="btn btn-secondary">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </div>
                <div class="availability-badge">
                    <span class="status-dot"></span>
                    Available for Freelance Projects
                </div>
            </div>
            <div class="hero-image">
                <div class="profile-container">
                    <div class="profile-glow"></div>
                    <div class="profile-image">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">About <span class="highlight">Me</span></h2>
                <p class="section-subtitle">IT Professional & Freelancer</p>
            </div>
            <div class="about-content">
                <div class="about-intro">
                    <p>
                        I am an IT professional with expertise in both hardware and software development. 
                        I specialize in creating innovative solutions for various technical challenges, 
                        from embedded systems to web applications.
                    </p>
                    <p>
                        My passion lies in bringing ideas to life through technology, whether it's building 
                        custom IoT devices with ESP32 and Arduino, developing robust web systems, or providing 
                        expert troubleshooting services.
                    </p>
                </div>
                <div class="about-cards">
                    <div class="about-card glass-card">
                        <div class="about-icon">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <h3>Hardware Projects</h3>
                        <p>ESP32, Arduino, IoT systems, automation, and embedded development</p>
                    </div>
                    <div class="about-card glass-card">
                        <div class="about-icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <h3>Software Development</h3>
                        <p>Web systems, database management, custom applications</p>
                    </div>
                    <div class="about-card glass-card">
                        <div class="about-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h3>Troubleshooting</h3>
                        <p>PC repair, system diagnostics, hardware optimization</p>
                    </div>
                    <div class="about-card glass-card">
                        <div class="about-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h3>Automation</h3>
                        <p>Home automation, industrial systems, smart solutions</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Services <span class="highlight">Offered</span></h2>
                <p class="section-subtitle">What I Can Do For You</p>
            </div>
            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <div class="service-card glass-card">
                        <div class="service-icon">
                            <i class="fas <?php echo htmlspecialchars($service['icon']); ?>"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p><?php echo htmlspecialchars($service['description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Get In <span class="highlight">Touch</span></h2>
                <p class="section-subtitle">Open for Freelance Projects and Client Commissions</p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fab fa-facebook-f"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Facebook</h4>
                            <a href="https://www.facebook.com/cj.garsia.9" target="_blank">facebook.com/cj.garsia.9</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fab fa-facebook-messenger"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Messenger</h4>
                            <a href="https://m.me/cj.garsia.9" target="_blank">m.me/cj.garsia.9</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Email</h4>
                            <a href="mailto:pannganibanv571@gmail.com">pannganibanv571@gmail.com</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fab fa-github"></i>
                        </div>
                        <div class="contact-details">
                            <h4>GitHub</h4>
                            <a href="#" target="_blank">github.com/yourusername</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div class="contact-details">
                            <h4>WhatsApp</h4>
                            <a href="#" target="_blank">+63 912 345 6789</a>
                        </div>
                    </div>
                    <div class="social-links">
                        <a href="https://www.facebook.com/cj.garsia.9" class="social-link facebook" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://m.me/cj.garsia.9" class="social-link messenger" target="_blank">
                            <i class="fab fa-facebook-messenger"></i>
                        </a>
                        <a href="#" class="social-link github" target="_blank">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="social-link whatsapp" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                <div class="contact-form glass-card">
                    <h3>Send Me a Message</h3>
                    <form action="contact.php" method="POST">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Your Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>&copy; 2024 IT Specialist Portfolio. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Floating Social Buttons -->
    <div class="floating-social">
        <a href="https://www.facebook.com/cj.garsia.9" class="social-btn facebook" target="_blank">
            <i class="fab fa-facebook-f"></i>
        </a>
        <a href="https://m.me/cj.garsia.9" class="social-btn messenger" target="_blank">
            <i class="fab fa-facebook-messenger"></i>
        </a>
        <a href="#" class="social-btn github" target="_blank">
            <i class="fab fa-github"></i>
        </a>
        <a href="#" class="social-btn whatsapp" target="_blank">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="assets/js/script.js"></script>
</body>
</html>
