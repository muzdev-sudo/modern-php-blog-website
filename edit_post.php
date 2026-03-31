<?php
// 1. Session Security
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'config/db.php';
$message = "";

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$post_id = $_GET['id'];

// Fetch all categories for the dropdown
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Fetch the existing post
try {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
    $stmt->bindParam(':id', $post_id);
    $stmt->execute();
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        die("Post not found!");
    }
} catch (PDOException $e) {
    die("Error fetching post: " . $e->getMessage());
}

// Handle Update Request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_post'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    
    // Default to existing image
    $image_name = $post['image'];

    // Handle Image Upload if a new file is selected
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $original_name = $_FILES['image']['name'];
        $image_name = time() . "_" . $original_name;
        $destination = "uploads/" . $image_name;
        
        move_uploaded_file($file_tmp, $destination);
    }

    if (!empty($title) && !empty($content) && !empty($category_id)) {
        try {
            $sql = "UPDATE posts SET title = :title, content = :content, image = :image, category_id = :category_id WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':image', $image_name);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':id', $post_id);

            if ($stmt->execute()) {
                header("Location: dashboard.php");
                exit;
            }
        } catch (PDOException $e) {
            $message = "Update Error: " . $e->getMessage();
        }
    } else {
        $message = "Please fill all required fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post - Amz's CMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar glass">
        <div class="nav-container">
            <a href="index.php" class="logo">CMS<span>Dashboard</span></a>
            <div class="nav-links">
                <a href="dashboard.php" class="btn btn-outline" style="margin-right: 15px;">Back to Dashboard</a>
                <a href="logout.php" class="btn btn-outline" style="border-color: rgba(239, 68, 68, 0.4); color: #f87171;">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container" style="max-width: 800px; margin-top: 40px; margin-bottom: 80px;">
        <div class="glass dashboard-container">
            <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 30px;">Edit Post</h2>

            <?php if(!empty($message)): ?>
                <div class="alert">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="edit_post.php?id=<?php echo $post['id']; ?>" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Post Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $post['category_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Cover Image (Leave blank to keep existing image)</label>
                    <?php if(!empty($post['image'])): ?>
                        <div style="margin-bottom: 15px;">
                            <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" width="150" style="border-radius: var(--radius-md); border: 1px solid var(--border);" alt="Current Cover">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control" accept="image/*" style="padding: 10px;">
                </div>

                <div class="form-group">
                    <label>Post Content</label>
                    <textarea name="content" class="form-control" rows="12" required style="resize: vertical;"><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" name="update_post" class="btn btn-primary">Update Post</button>
                    <a href="dashboard.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>

        </div>
    </main>

</body>
</html>
