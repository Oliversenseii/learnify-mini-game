<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Level - Word Search</title>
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
    </style>
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Create Level</h1>
        </header>
        <div class="game-container">
            <div class="game-content">
                <div class="grid-container">
                    <?php if (isset($_SESSION['error_message'])): ?>
                        <p style="color: red;"><?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?></p>
                    <?php endif; ?>
                    <form method="POST" action="index.php?action=create_level" class="form-group" enctype="multipart/form-data">
                        <label>Level Number:</label>
                        <input type="number" name="level_number" required><br>
                        <label>Category:</label>
                        <input type="text" name="Category" required><br>
                        <label>Words (comma-separated):</label>
                        <textarea name="words" placeholder="e.g., CAT, DOG, BIRD" class="wide-textarea" required></textarea><br>
                        <label>Level Image (optional):</label>
                        <input type="file" name="image" accept="image/*"><br>
                        <button type="submit" class="btn">Create Level</button>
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