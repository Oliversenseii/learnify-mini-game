<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Category - Word Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Update Category</h1>
        </header>
        <div class="game-container">
            <div class="game-content">
                <div class="grid-container">
                    <form method="POST" action="index.php?action=update_category&id=<?php echo htmlspecialchars($category['id']); ?>" class="form-group">
                        <label>Name:</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required><br>
                        <label>Strand:</label>
                        <input type="text" name="strand" value="<?php echo htmlspecialchars($category['strand']); ?>" required><br>
                        <button type="submit" class="btn">Update Category</button>
                    </form>
                    <a href="index.php?action=admin_dashboard" class="btn">Back to Dashboard</a>
                </div>
            </div>
        </div>
        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>