<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leaderboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Leaderboard</h1>
        <table>
            <tr><th>Rank</th><th>Student Name</th><th>Category</th><th>Time Taken</th></tr>
            <?php foreach ($leaderboard as $index => $entry): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo $entry['student_name']; ?></td>
                    <td><?php echo $entry['category_name']; ?></td>
                    <td><?php echo substr($entry['time_taken'], 0, 8); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <a href="index.php?action=student" class="btn">Back to Game</a>
    </div>
</body>
</html>