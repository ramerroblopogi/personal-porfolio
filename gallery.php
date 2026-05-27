<?php
require_once 'config/config.php';

// Fetch images
$images = $pdo->query("SELECT * FROM gallery_images ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - IT Specialist Portfolio</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">Portfolio</a>
            <ul class="nav-links">
                <li><a href="index.php#home">Home</a></li>
                <li><a href="index.php#about">About</a></li>
                <li><a href="gallery.php" class="active">Gallery</a></li>
                <li><a href="videos.php">Videos</a></li>
                <li><a href="index.php#services">Services</a></li>
                <li><a href="index.php#contact">Contact</a></li>
            </ul>
            <button class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Proof of <span class="highlight">Work</span></h2>
                <p class="section-subtitle">My Projects and Achievements</p>
            </div>
            <div class="gallery-grid">
                <?php if ($images): ?>
                    <?php foreach ($images as $image): ?>
                        <div class="gallery-item glass-card">
                            <div class="gallery-image">
                                <img src="assets/images/<?php echo htmlspecialchars($image['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($image['title']); ?>"
                                     data-full="assets/images/<?php echo htmlspecialchars($image['image_path']); ?>">
                                <div class="gallery-overlay">
                                    <div class="gallery-info">
                                        <h3><?php echo htmlspecialchars($image['title']); ?></h3>
                                        <?php if ($image['category']): ?>
                                            <span class="gallery-category"><?php echo htmlspecialchars($image['category']); ?></span>
                                        <?php endif; ?>
                                        <button class="btn btn-lightbox" data-src="assets/images/<?php echo htmlspecialchars($image['image_path']); ?>">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="gallery-item-caption">
                                <h4><?php echo htmlspecialchars($image['title']); ?></h4>
                                <?php if ($image['description']): ?>
                                    <p><?php echo htmlspecialchars($image['description']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-content">
                        <i class="fas fa-images"></i>
                        <p>No images uploaded yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div class="lightbox" id="lightbox">
        <span class="lightbox-close">&times;</span>
        <img class="lightbox-content" id="lightbox-img">
        <div class="lightbox-caption"></div>
    </div>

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
