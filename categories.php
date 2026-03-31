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
// EDIT MODE SETUP (Variables)
// ==========================================
$edit_mode = false;
$edit_id = "";
$edit_name = "";

// Agar URL mein 'edit_id' aaya hai toh data fetch karo
if (isset($_GET['edit_id'])) {
    $edit_mode = true;
    $edit_id = $_GET['edit_id'];

    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->bindParam(':id', $edit_id);
    $stmt->execute();
    $category_to_edit = $stmt->fetch(PDO::FETCH_ASSOC);

    // Purana naam variable mein save kar liya form mein dikhane ke liye
    if ($category_to_edit) {
        $edit_name = $category_to_edit['name'];
    }
}

// ==========================================
// CREATE LOGIC (Add Category)
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    if (!empty($category_name)) {
        try {
            $sql = "INSERT INTO categories (name) VALUES (:name)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':name', $category_name);
            if ($stmt->execute()) {
                header("Location: categories.php"); // Refresh URL
                exit;
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}

// ==========================================
// UPDATE LOGIC (Edit Category Save karna)
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_category'])) {
    $id = $_POST['category_id']; // Hidden input se ID pakri
    $new_name = trim($_POST['category_name']); // Form se naya naam pakra

    if (!empty($new_name)) {
        try {
            // UPDATE ki SQL Query
            $sql = "UPDATE categories SET name = :name WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':name', $new_name);
            $stmt->bindParam(':id', $id);
            if ($stmt->execute()) {
                header("Location: categories.php"); // Form reset karne ke liye redirect
                exit;
            }
        } catch (PDOException $e) {
            $message = "Update Error: " . $e->getMessage();
        }
    }
}

// ==========================================
// DELETE LOGIC
// ==========================================
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    try {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $delete_id);
        if ($stmt->execute()) {
            header("Location: categories.php");
            exit;
        }
    } catch (PDOException $e) {
        $message = "Delete Error: " . $e->getMessage();
    }
}

// ==========================================
// READ LOGIC
// ==========================================
try {
    $sql = "SELECT * FROM categories ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Amz's CMS</title>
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

    <main class="container" style="max-width: 800px; margin-top: 40px; margin-bottom: 60px;">
        
        <!-- Add/Edit Category Form -->
        <div class="glass dashboard-container" style="margin-bottom: 40px;">
            <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 25px;">
                <?php echo $edit_mode ? "Update Category" : "Add New Category"; ?>
            </h2>

            <?php if(!empty($message)): ?>
                <div class="alert">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="categories.php" style="display: flex; gap: 15px; align-items: flex-end;">

                <?php if($edit_mode): ?>
                    <input type="hidden" name="category_id" value="<?php echo $edit_id; ?>">
                <?php endif; ?>

                <div class="form-group" style="margin-bottom: 0; flex: 1;">
                    <label><?php echo $edit_mode ? "Category Name" : "Category Name"; ?></label>
                    <input type="text" name="category_name" class="form-control" value="<?php echo htmlspecialchars($edit_name); ?>" placeholder="e.g. Technology" required>
                </div>

                <?php if($edit_mode): ?>
                    <button type="submit" name="update_category" class="btn btn-primary" style="background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);">Update</button>
                    <a href="categories.php" class="btn btn-outline">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                <?php endif; ?>

            </form>
        </div>

        <!-- Categories Table -->
        <div class="glass dashboard-container">
            <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 25px;">Existing Categories</h3>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Category Name</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($categories) > 0): ?>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td style="color: var(--text-muted);">#<?php echo $cat['id']; ?></td>
                                    <td style="font-weight: 500;"><?php echo htmlspecialchars($cat['name']); ?></td>
                                    <td style="text-align: right;">
                                        <a href="categories.php?edit_id=<?php echo $cat['id']; ?>" style="color: #60a5fa; text-decoration: none; font-weight: 500; font-size: 0.9rem; margin-right: 15px;">Edit</a>
                                        <a href="categories.php?delete_id=<?php echo $cat['id']; ?>" onclick="return confirm('Are you sure you want to delete this category?');" style="color: #f87171; text-decoration: none; font-weight: 500; font-size: 0.9rem;">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align: center; padding: 40px; color: var(--text-muted);">No categories added yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>