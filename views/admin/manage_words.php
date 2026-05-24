<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Words - Category <?php echo htmlspecialchars($category['id']); ?> - Word Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
    <style>
        /* Admin Table Styling */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-family: 'Poppins', sans-serif;
        }

        .admin-table th,
        .admin-table td {
            padding: 12px 15px;
            text-align: left;
            border: 1px solid #ddd;
        }

        .admin-table th {
            background-color: #2c3e50;
            color: #fff;
            font-weight: 600;
        }

        .admin-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .admin-table tr:hover {
            background-color: #f1f1f1;
        }

        /* Action Buttons Container */
        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Edit and Delete Button Styles */
        .edit-btn, .delete-btn {
            display: inline-block;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        /* Edit Button */
        .edit-btn {
            background-color: #2ecc71;
            color: #fff;
        }

        .edit-btn:hover {
            background-color: #27ae60;
        }

        /* Delete Button */
        .delete-btn {
            background-color: #e74c3c;
            color: #fff;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-table th,
            .admin-table td {
                padding: 8px 10px;
                font-size: 14px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }

            .edit-btn, .delete-btn {
                padding: 6px 12px;
                font-size: 12px;
                width: 100%;
                box-sizing: border-box;
            }
        }

        @media (max-width: 480px) {
            .admin-table th,
            .admin-table td {
                padding: 6px 8px;
                font-size: 12px;
            }

            .admin-table {
                font-size: 12px;
            }

            .edit-btn, .delete-btn {
                padding: 5px 10px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Manage Words - Category <?php echo htmlspecialchars($category['name']); ?></h1>
        </header>
        <div class="game-container">
            <div class="game-content">
                <div class="grid-container">
                    <h2>Words for <?php echo htmlspecialchars($category['name']); ?></h2>
                    <a href="index.php?action=create_word&category_id=<?php echo $category['id']; ?>" class="btn">Add New Word</a>
                    <a href="index.php?action=admin_dashboard" class="btn">Back to Dashboard</a>
                    <table border="1" class="admin-table">
                        <thead>
                            <tr>
                                <!-- <th>Word ID</th> -->
                                <th>Word</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($words)): ?>
                                <tr>
                                    <td colspan="3">No words found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($words as $word): ?>
                                    <tr>
                                        <!-- <td><?php echo htmlspecialchars($word['id']); ?></td> -->
                                        <td><?php echo htmlspecialchars($word['word']); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="index.php?action=update_word&id=<?php echo $word['id']; ?>" class="edit-btn">Edit</a>
                                                <a href="index.php?action=delete_word&id=<?php echo $word['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>