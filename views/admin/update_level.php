<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Level - Word Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
    <style>
        .wide-textarea {
            width: 100%;
            height: 150px;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            resize: vertical;
        }
        .current-image {
            margin: 10px 0;
            max-width: 300px;
        }
    </style>
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Update Level</h1>
        </header>
        <div class="game-container">
            <div class="game-content">
                <div class="grid-container">
                    <?php if (isset($_SESSION['error_message'])): ?>
                        <p style="color: red;"><?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?></p>
                    <?php endif; ?>
                    <form method="POST" action="index.php?action=update_level&id=<?php echo htmlspecialchars($level['id']); ?>" class="form-group" enctype="multipart/form-data">
                        <label>Level Number:</label>
                        <input type="number" name="level_number" value="<?php echo htmlspecialchars($level['level_number']); ?>" required><br>
                        <label>Category:</label>
                        <input type="text" name="Category" value="<?php echo htmlspecialchars($level['Category']); ?>" required><br>
                        <label>Words (comma-separated):</label>
                        <textarea name="words" class="wide-textarea" required><?php echo htmlspecialchars(implode(', ', $level['words'])); ?></textarea><br>
                        <label>Current Image:</label><br>
                        <?php if ($level['image']): ?>
                            <img src="../../<?php echo htmlspecialchars($level['image']); ?>" alt="Current Level Image" class="current-image"><br>
                        <?php else: ?>
                            <p>No image uploaded.</p>
                        <?php endif; ?>
                        <label>Upload New Image (optional):</label>
                        <input type="file" name="image" accept="image/*"><br>
                        <button type="submit" class="btn">Update Level</button>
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