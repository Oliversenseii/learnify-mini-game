<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Word Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Admin Login</h1>
        </header>
        <div class="game-container">
            <div class="game-content">
                <div class="grid-container">
                    <?php if (isset($error)): ?>
                        <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
                    <?php endif; ?>
                    <form method="POST" action="index.php?action=admin_login" class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" required><br>
                        <label>Password:</label>
                        <input type="password" name="password" required><br>
                        <button type="submit" class="btn">Login</button>
                    </form>
                    <a href="index.php?action=student" class="btn">Back to Student Login</a>
                    <a href="index.php?action=professor_login" class="btn">Professor Login</a>
                </div>
            </div>
        </div>
        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>