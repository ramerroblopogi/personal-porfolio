<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $video_type = $_POST['video_type'] ?? 'upload';
    $video_url = trim($_POST['video_url'] ?? '');
    
    if ($video_type === 'upload') {
        if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['video/mp4', 'video/webm', 'video/ogg'];
            $file_type = $_FILES['video']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $extension = pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $extension;
                $upload_path = '../assets/videos/' . $filename;
                
                if (move_uploaded_file($_FILES['video']['tmp_name'], $upload_path)) {
                    try {
                        $stmt = $pdo->prepare("INSERT INTO gallery_videos (title, description, video_path, video_type) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$title, $description, $filename, 'upload']);
                        $message = 'Video uploaded successfully!';
                    } catch(PDOException $e) {
                        $message = 'Database error: ' . $e->getMessage();
                    }
                } else {
                    $message = 'Failed to upload file.';
                }
            } else {
                $message = 'Invalid file type. Only MP4, WEBM, and OGG allowed.';
            }
        } else {
            $message = 'Please select a video.';
        }
    } else {
        // Embed video (YouTube/Facebook)
        if (!empty($video_url)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO gallery_videos (title, description, video_path, video_type) VALUES (?, ?, ?, ?)");
                $stmt->execute([$title, $description, $video_url, $video_type]);
                $message = 'Video added successfully!';
            } catch(PDOException $e) {
                $message = 'Database error: ' . $e->getMessage();
            }
        } else {
            $message = 'Please enter video URL.';
        }
    }
}

// Get existing videos
$videos = $pdo->query("SELECT * FROM gallery_videos ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Videos - Portfolio</title>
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
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="upload-image.php" class="nav-link">
                    <i class="fas fa-image"></i> Upload Images
                </a>
                <a href="upload-video.php" class="nav-link active">
                    <i class="fas fa-video"></i> Upload Videos
                </a>
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1>Upload Videos</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                </div>
            </header>

            <?php if ($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="content-card">
                <h2><i class="fas fa-upload"></i> Upload New Video</h2>
                <form method="POST" enctype="multipart/form-data" class="upload-form">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="video_type">Video Type</label>
                        <select id="video_type" name="video_type" onchange="toggleVideoInput()">
                            <option value="upload">Upload Video File</option>
                            <option value="youtube">YouTube Embed</option>
                            <option value="facebook">Facebook Embed</option>
                        </select>
                    </div>
                    
                    <div class="form-group" id="upload-group">
                        <label for="video">Video File</label>
                        <input type="file" id="video" name="video" accept="video/*">
                    </div>
                    
                    <div class="form-group" id="url-group" style="display: none;">
                        <label for="video_url">Video URL</label>
                        <input type="text" id="video_url" name="video_url" placeholder="Enter YouTube or Facebook video URL">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload Video
                    </button>
                </form>
            </div>

            <div class="content-card">
                <h2><i class="fas fa-video"></i> Uploaded Videos</h2>
                <div class="gallery-grid">
                    <?php foreach ($videos as $vid): ?>
                        <div class="gallery-item">
                            <div class="video-placeholder">
                                <i class="fas fa-play-circle"></i>
                            </div>
                            <div class="gallery-item-info">
                                <h4><?php echo htmlspecialchars($vid['title']); ?></h4>
                                <p><?php echo htmlspecialchars($vid['video_type']); ?></p>
                                <a href="delete-video.php?id=<?php echo $vid['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this video?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleVideoInput() {
            const videoType = document.getElementById('video_type').value;
            const uploadGroup = document.getElementById('upload-group');
            const urlGroup = document.getElementById('url-group');
            const videoInput = document.getElementById('video');
            const urlInput = document.getElementById('video_url');
            
            if (videoType === 'upload') {
                uploadGroup.style.display = 'block';
                urlGroup.style.display = 'none';
                videoInput.required = true;
                urlInput.required = false;
            } else {
                uploadGroup.style.display = 'none';
                urlGroup.style.display = 'block';
                videoInput.required = false;
                urlInput.required = true;
            }
        }
    </script>
</body>
</html>
