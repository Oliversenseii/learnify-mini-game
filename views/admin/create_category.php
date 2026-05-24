<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Category - Word Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Create Category</h1>
        </header>
        <div class="game-container">
            <div class="game-content">
                <div class="grid-container">
                    <form method="POST" action="index.php?action=create_category" class="form-group">
                        <label>Name:</label>
                        <input type="text" name="name" required><br>
                        <label>Strand:</label>
                        <input type="text" name="strand" required><br>
                        <button type="submit" class="btn">Create Category</button>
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