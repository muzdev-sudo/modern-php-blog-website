<?php
session_start();

// Gatekeeper
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'config/db.php';

// ==========================================
// POSTS FETCH KARNA (With SQL JOIN)
// ==========================================
try {
    // JOIN Query: Posts table ko Categories aur Users table ke sath jora
    $sql = "SELECT posts.*, categories.name AS category_name, users.username AS author
            FROM posts
            LEFT JOIN categories ON posts.category_id = categories.id
            LEFT JOIN users ON posts.user_id = users.id
            ORDER BY posts.id DESC";

    $stmt = $pdo->query($sql);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching posts: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Amz's CMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <!-- Navbar -->
    <nav class="navbar glass">
        <div class="nav-container">
            <a href="index.php" class="logo">CMS<span>Dashboard</span></a>
            <div class="nav-links">
                <span style="color: var(--text-muted); margin-right: 20px;">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?>!</strong></span>
                <a href="logout.php" class="btn btn-outline" style="border-color: rgba(239, 68, 68, 0.4); color: #f87171;">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container" style="max-width: 1000px; margin-top: 40px;">
        <div class="glass dashboard-container">
            
            <div class="admin-header">
                <h2 style="font-size: 1.8rem; font-weight: 700;">All Published Posts</h2>
                <div style="display: flex; gap: 10px;">
                    <a href="categories.php" class="btn btn-outline">Manage Categories</a>
                    <a href="add_post.php" class="btn btn-primary">Add New Post</a>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($posts) > 0): ?>
                            <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td style="color: var(--text-muted);">#<?php echo $post['id']; ?></td>
                                    <td>
                                        <?php if(!empty($post['image'])): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" class="table-thumbnail" alt="Cover">
                                        <?php else: ?>
                                            <div class="table-thumbnail" style="background: rgba(255,255,255,0.05); display: flex; align-items:center; justify-content:center; border: 1px dashed var(--border-glass);">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted);"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-weight: 500;"><?php echo htmlspecialchars($post['title']); ?></td>
                                    <td><span style="background: rgba(79, 70, 229, 0.1); color: #818cf8; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;"><?php echo htmlspecialchars($post['category_name']); ?></span></td>
                                    <td><?php echo htmlspecialchars($post['author']); ?></td>
                                    <td style="text-align: right;">
                                        <a href="edit_post.php?id=<?php echo $post['id']; ?>" style="color: var(--primary); text-decoration: none; font-weight: 500; font-size: 0.9rem; margin-right: 15px;">Edit</a>
                                        <a href="delete_post.php?id=<?php echo $post['id']; ?>" onclick="return confirm('Are you sure you want to delete this post?');" style="color: #f87171; text-decoration: none; font-weight: 500; font-size: 0.9rem;">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">No posts available.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

</body>
</html>