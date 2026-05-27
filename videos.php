<?php
require_once 'config/config.php';

// Fetch videos
$videos = $pdo->query("SELECT * FROM gallery_videos ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Videos - IT Specialist Portfolio</title>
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
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="videos.php" class="active">Videos</a></li>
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

    <!-- Videos Section -->
    <section class="videos-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Video <span class="highlight">Showcase</span></h2>
                <p class="section-subtitle">Project Demonstrations</p>
            </div>
            <div class="video-grid">
                <?php if ($videos): ?>
                    <?php foreach ($videos as $video): ?>
                        <div class="video-card glass-card">
                            <div class="video-thumbnail">
                                <?php if ($video['video_type'] === 'upload'): ?>
                                    <video controls class="video-player">
                                        <source src="assets/videos/<?php echo htmlspecialchars($video['video_path']); ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                <?php elseif ($video['video_type'] === 'youtube'): ?>
                                    <div class="video-embed">
                                        <?php
                                            $youtube_id = getYoutubeId($video['video_path']);
                                            if ($youtube_id):
                                        ?>
                                            <iframe src="https://www.youtube.com/embed/<?php echo $youtube_id; ?>" 
                                                    frameborder="0" 
                                                    allowfullscreen></iframe>
                                        <?php else: ?>
                                            <p>Invalid YouTube URL</p>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif ($video['video_type'] === 'facebook'): ?>
                                    <div class="video-embed">
                                        <iframe src="<?php echo htmlspecialchars($video['video_path']); ?>" 
                                                frameborder="0" 
                                                allowfullscreen></iframe>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="video-info">
                                <h3><?php echo htmlspecialchars($video['title']); ?></h3>
                                <?php if ($video['description']): ?>
                                    <p><?php echo htmlspecialchars($video['description']); ?></p>
                                <?php endif; ?>
                                <span class="video-type-badge"><?php echo htmlspecialchars($video['video_type']); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-content">
                        <i class="fas fa-video"></i>
                        <p>No videos uploaded yet.</p>
                    </div>
                <?php endif; ?>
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

<?php
function getYoutubeId($url) {
    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $match);
    return isset($match[1]) ? $match[1] : null;
}
?>
