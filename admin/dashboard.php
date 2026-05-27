<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get statistics
$image_count = $pdo->query("SELECT COUNT(*) FROM gallery_images")->fetchColumn();
$video_count = $pdo->query("SELECT COUNT(*) FROM gallery_videos")->fetchColumn();
$message_count = $pdo->query("SELECT COUNT(*) FROM messages WHERE status = 'unread'")->fetchColumn();

// Get recent images
$recent_images = $pdo->query("SELECT * FROM gallery_images ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Get recent videos
$recent_videos = $pdo->query("SELECT * FROM gallery_videos ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-cog"></i> Admin Panel</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="upload-image.php" class="nav-link">
                    <i class="fas fa-image"></i> Upload Images
                </a>
                <a href="upload-video.php" class="nav-link">
                    <i class="fas fa-video"></i> Upload Videos
                </a>
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                </div>
            </header>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $image_count; ?></h3>
                        <p>Images</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-video"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $video_count; ?></h3>
                        <p>Videos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $message_count; ?></h3>
                        <p>Unread Messages</p>
                    </div>
                </div>
            </div>

            <div class="content-grid">
                <div class="content-card">
                    <h2><i class="fas fa-image"></i> Recent Images</h2>
                    <?php if ($recent_images): ?>
                        <div class="recent-items">
                            <?php foreach ($recent_images as $img): ?>
                                <div class="recent-item">
                                    <img src="../assets/images/<?php echo htmlspecialchars($img['image_path']); ?>" alt="<?php echo htmlspecialchars($img['title']); ?>">
                                    <div class="item-info">
                                        <h4><?php echo htmlspecialchars($img['title']); ?></h4>
                                        <small><?php echo date('M d, Y', strtotime($img['created_at'])); ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p>No images uploaded yet.</p>
                    <?php endif; ?>
                </div>

                <div class="content-card">
                    <h2><i class="fas fa-video"></i> Recent Videos</h2>
                    <?php if ($recent_videos): ?>
                        <div class="recent-items">
                            <?php foreach ($recent_videos as $vid): ?>
                                <div class="recent-item">
                                    <div class="video-placeholder">
                                        <i class="fas fa-play-circle"></i>
                                    </div>
                                    <div class="item-info">
                                        <h4><?php echo htmlspecialchars($vid['title']); ?></h4>
                                        <small><?php echo date('M d, Y', strtotime($vid['created_at'])); ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p>No videos uploaded yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
