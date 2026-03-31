<?php
// 1. Database connection
require 'config/db.php';

// 2. Check karna ke URL mein ID aayi hai ya nahi
if (!isset($_GET['id'])) {
    // Agar ID nahi hai, toh wapis home page par bhej do
    header("Location: index.php");
    exit;
}

$post_id = $_GET['id'];

// ==========================================
// 3. SINGLE POST FETCH KARNA (With JOIN)
// ==========================================
try {
    $sql = "SELECT posts.*, categories.name AS category_name, users.username AS author
            FROM posts
            JOIN categories ON posts.category_id = categories.id
            JOIN users ON posts.user_id = users.id
            WHERE posts.id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $post_id);
    $stmt->execute();

    // Sirf ek post chahiye isliye fetch() use kiya hai (fetchAll nahi)
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    // Agar user ne URL mein koi aisi ID likh di jo database mein nahi hai
    if (!$post) {
        die("Yeh post majood nahi hai! <a href='index.php'>Wapis jayen</a>");
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - Amz's CMS</title>
    <link rel="stylesheet" href="style.css">
    <meta name="description" content="<?php echo htmlspecialchars(mb_substr($post['content'], 0, 150)); ?>">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar glass">
        <div class="nav-container">
            <a href="index.php" class="logo">CMS<span>Blog</span></a>
            <div class="nav-links">
                <a href="index.php" class="btn btn-outline">⬅ Back to Home</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container">
        <article class="glass" style="margin-top: 40px; padding: 40px; border-radius: var(--radius-lg);">
            
            <header class="article-header">
                <span class="category-badge" style="position: static; display: inline-block; margin-bottom: 20px;">
                    <?php echo htmlspecialchars($post['category_name']); ?>
                </span>
                
                <h1 class="article-title gradient-text"><?php echo htmlspecialchars($post['title']); ?></h1>
                
                <div class="post-meta" style="justify-content: center; margin-top: 20px;">
                    <span class="author-avatar"><?php echo strtoupper(substr($post['author'], 0, 1)); ?></span>
                    <span class="author-name">Written by <strong><?php echo htmlspecialchars($post['author']); ?></strong></span>
                </div>
            </header>

            <?php if(!empty($post['image'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="Cover Image for <?php echo htmlspecialchars($post['title']); ?>" class="article-hero-img">
            <?php endif; ?>

            <div class="article-content">
                <?php
                    // Display content with HTML line breaks
                    echo nl2br(htmlspecialchars($post['content']));
                ?>
            </div>
            
        </article>
    </main>

    <!-- Footer -->
    <footer class="site-footer text-center">
        <p>&copy; <?php echo date('Y'); ?> Amz's CMS. All rights reserved. Built with ❤️ and Vanilla CSS.</p>
    </footer>

</body>
</html>