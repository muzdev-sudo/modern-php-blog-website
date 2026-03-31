<?php
require 'config/db.php';

// ==========================================
// SEARCH LOGIC & POSTS FETCH KARNA
// ==========================================
$search_query = "";

try {
    // Agar user ne search box mein kuch likh kar enter kiya hai
    if (isset($_GET['search']) && !empty(trim($_GET['search']))) {

        $search_query = trim($_GET['search']);

        // LIKE Query: Title YA Content dono mein dhoondo
        $sql = "SELECT posts.*, categories.name AS category_name, users.username AS author
                FROM posts
                JOIN categories ON posts.category_id = categories.id
                JOIN users ON posts.user_id = users.id
                WHERE posts.title LIKE :search OR posts.content LIKE :search
                ORDER BY posts.id DESC LIMIT 10";

        $stmt = $pdo->prepare($sql);

        // % wildcard attach kiya apne search word ke aage aur peeche
        $stmt->bindValue(':search', '%' . $search_query . '%');
        $stmt->execute();

    } else {
        // Agar koi search nahi kar raha, toh normal saari posts lao (Purana logic)
        $sql = "SELECT posts.*, categories.name AS category_name, users.username AS author
                FROM posts
                JOIN categories ON posts.category_id = categories.id
                JOIN users ON posts.user_id = users.id
                ORDER BY posts.id DESC LIMIT 10";

        $stmt = $pdo->query($sql);
    }

    $all_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amz's CMS - Premium Articles</title>
    <link rel="stylesheet" href="style.css">
    <!-- Meta tags for SEO -->
    <meta name="description" content="Discover the latest stories and insights on Amz's CMS Blog.">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar glass">
        <div class="nav-container">
            <a href="index.php" class="logo">CMS<span>Blog</span></a>
            <div class="nav-links">
                <a href="login.php" class="btn btn-outline">Admin Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-content">
            <h1 class="gradient-text">Welcome to My Universe</h1>
            <p>Discover the latest stories, insights, and updates.</p>
            
            <form class="search-box" method="GET" action="index.php">
                <div class="search-input-wrapper glass">
                    <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" name="search" placeholder="Search for amazing articles..." value="<?php echo htmlspecialchars($search_query); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>

            <?php if(!empty($search_query)): ?>
                <p class="search-results-text">Showing results for: <strong>"<?php echo htmlspecialchars($search_query); ?>"</strong> | <a href="index.php" class="clear-search">Clear Search</a></p>
            <?php endif; ?>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <?php if (count($all_posts) > 0): ?>
            <div class="posts-grid">
                <?php foreach ($all_posts as $post): ?>
                    <article class="post-card glass">
                        <div class="post-image-wrapper">
                            <?php if(!empty($post['image'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="Cover Image for <?php echo htmlspecialchars($post['title']); ?>" class="post-image">
                            <?php else: ?>
                                <div class="post-image-placeholder">No Image</div>
                            <?php endif; ?>
                            <span class="category-badge"><?php echo htmlspecialchars($post['category_name']); ?></span>
                        </div>
                        
                        <div class="post-content">
                            <h2 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h2>
                            
                            <div class="post-meta">
                                <span class="author-avatar"><?php echo strtoupper(substr($post['author'], 0, 1)); ?></span>
                                <span class="author-name"><?php echo htmlspecialchars($post['author']); ?></span>
                            </div>
                            
                            <p class="post-excerpt">
                                <?php echo htmlspecialchars(mb_substr($post['content'], 0, 110)) . "..."; ?>
                            </p>
                            
                            <a href="view_post.php?id=<?php echo $post['id']; ?>" class="read-more">
                                Read Full Article 
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state glass">
                <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted); margin-bottom: 20px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <h2>No articles found</h2>
                <p>We couldn't find any articles matching "<?php echo htmlspecialchars($search_query); ?>". Try searching with different keywords.</p>
            </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="site-footer text-center">
        <p>&copy; <?php echo date('Y'); ?> Amz's CMS. All rights reserved. Built with ❤️ and Vanilla CSS.</p>
    </footer>

</body>
</html>