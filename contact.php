<?php
require_once 'config/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message_text = trim($_POST['message'] ?? '');
    
    if (!empty($name) && !empty($email) && !empty($message_text)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message_text]);
            $message = 'Message sent successfully!';
        } catch(PDOException $e) {
            $message = 'Error sending message. Please try again.';
        }
    } else {
        $message = 'Please fill in all fields.';
    }
}

header('Location: index.php#contact');
exit;
?>
