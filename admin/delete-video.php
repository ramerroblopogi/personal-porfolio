<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get video info
    $stmt = $pdo->prepare("SELECT video_path, video_type FROM gallery_videos WHERE id = ?");
    $stmt->execute([$id]);
    $video = $stmt->fetch();
    
    if ($video) {
        // Delete file if it's an uploaded video
        if ($video['video_type'] === 'upload') {
            $file_path = '../assets/videos/' . $video['video_path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM gallery_videos WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header('Location: upload-video.php');
exit;
?>
