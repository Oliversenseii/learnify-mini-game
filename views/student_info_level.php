<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Level Game - Student Info</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="views/styles.css">
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Word Search Level Challenge</h1>
        </header>
        <div class="game-container">
            <div class="game-content">
                <div class="grid-container">
                    <h2>Enter Your Information</h2>
                    <?php if (isset($error)): ?>
                        <p class="error"><?php echo $error; ?></p>
                    <?php endif; ?>
                    <form method="POST" action="index.php?action=student_info_level" class="form-group">
                        <label>Name:</label>
                        <input type="text" name="student_name" required><br>
                        <label>Email:</label>
                        <input type="email" name="student_email" required><br>
                        <label>Password:</label>
                        <input type="password" name="password" required><br>
                        <button type="submit" class="btn">Start Level Game</button>
                    </form>
                    <a href="index.php?action=student" class="btn">Back to Regular Game</a>
                </div>
            </div>
        </div>
        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>