<?php
// 1. Session Security
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'config/db.php';

// Check karein ke URL mein 'id' aayi hai ya nahi
if (isset($_GET['id'])) {
    $post_id = $_GET['id'];

    try {
        // STEP 1: Post ki details database se nikalein taake image ka naam mil sake
        $stmt = $pdo->prepare("SELECT image FROM posts WHERE id = :id");
        $stmt->bindParam(':id', $post_id);
        $stmt->execute();
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        // STEP 2: Agar post mil gayi aur usme image bhi hai
        if ($post && !empty($post['image'])) {
            $image_path = "uploads/" . $post['image']; // Image ka mukammal rasta

            // Check karein ke file waqai wahan majood hai ya nahi
            if (file_exists($image_path)) {
                unlink($image_path); // YEH MAGIC FUNCTION HAI JO SERVER SE FILE DELETE KARTA HAI
            }
        }

        // STEP 3: Ab safely database se post ko delete kar dein
        $delete_stmt = $pdo->prepare("DELETE FROM posts WHERE id = :id");
        $delete_stmt->bindParam(':id', $post_id);
        $delete_stmt->execute();

        // Delete hone ke baad wapis dashboard par bhej do
        header("Location: dashboard.php");
        exit;

    } catch (PDOException $e) {
        die("Delete Error: " . $e->getMessage());
    }
} else {
    // Agar URL mein ID hi nahi hai, toh wapis dashboard bhej do
    header("Location: dashboard.php");
    exit;
}
?>