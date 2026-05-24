<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Word - Word Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Update Word</h1>
        </header>
        <div class="game-container">
            <div class="game-content">
                <div class="grid-container">
                    <form method="POST" action="index.php?action=update_word&id=<?php echo $word['id']; ?>" class="form-group">
                        <label>Word:</label>
                        <input type="text" name="word" value="<?php echo htmlspecialchars($word['word']); ?>" required><br>
                        <button type="submit" class="btn">Update Word</button>
                    </form>
                    <a href="index.php?action=manage_words&category_id=<?php echo $word['category_id']; ?>" class="btn">Back to Words</a>
                </div>
            </div>
        </div>
        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>