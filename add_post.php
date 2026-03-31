<?php
// 1. Session Security
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'config/db.php';
$message = "";

// ==========================================
// 2. CATEGORIES FETCH KARNA (Dropdown ke liye)
// ==========================================
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// ==========================================
// 3. POST & IMAGE UPLOAD LOGIC
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_post'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $user_id = $_SESSION['user_id']; // Logged-in user ki ID session se li

    // IMAGE UPLOAD SYSTEM
    $image_name = ""; // Default empty name

    // Check karein agar user ne koi file select ki hai aur error '0' hai (matlab koi masla nahi aya)
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $file_tmp = $_FILES['image']['tmp_name']; // File ka temporary rasta
        $original_name = $_FILES['image']['name']; // File ka asli naam (jaise cat.jpg)

        // Image ka naam unique banaya (taake agar do log cat.jpg upload karein toh overwrite na ho)
        // time() current time ko numbers mein deta hai, jise hum naam ke shuru mein laga dete hain
        $image_name = time() . "_" . $original_name;

        $destination = "uploads/" . $image_name; // Kahan save karna hai?

        // PHP function jo file ko temporary jagah se pakar kar hamare 'uploads' folder mein phenk dega
        move_uploaded_file($file_tmp, $destination);
    }

    // DATABASE MEIN SAVE KARNA (Prepared Statement)
    if (!empty($title) && !empty($content) && !empty($category_id)) {
        try {
            $sql = "INSERT INTO posts (title, content, image, category_id, user_id)
                    VALUES (:title, :content, :image, :category_id, :user_id)";
            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':image', $image_name);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':user_id', $user_id);

            if ($stmt->execute()) {
                $message = "Post successfully publish ho gayi hai!";
            }
        } catch (PDOException $e) {
            $message = "Post Error: " . $e->getMessage();
        }
    } else {
        $message = "Title, Content, aur Category dena zaroori hai!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Post - Amz's CMS</title>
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
            <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 30px;">Create a New Post</h2>

            <?php if(!empty($message)): ?>
                <div class="alert <?php echo (strpos($message, 'Error') !== false) ? '' : 'alert-success'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Post Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter post title" required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>">
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Cover Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" style="padding: 10px;">
                </div>

                <div class="form-group">
                    <label>Post Content</label>
                    <textarea name="content" class="form-control" rows="12" placeholder="Write your amazing content here..." required style="resize: vertical;"></textarea>
                </div>

                <button type="submit" name="add_post" class="btn btn-primary" style="margin-top: 20px;">Publish Post</button>
            </form>

        </div>
    </main>

</body>
</html>