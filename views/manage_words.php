<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Words</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #333;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .manage-wrapper {
            width: 100%;
            max-width: 1000px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .manage-header {
            background: #2a5298;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .manage-header h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .manage-container {
            padding: 30px;
            flex: 1;
        }

        .manage-content {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        h2 {
            font-size: 20px;
            color: #2a5298;
            margin-top: 15px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 500;
        }

        .form-group {
            margin: 20px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .form-group label {
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }

        .form-group select,
        .form-group input {
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 100%;
            max-width: 300px;
            transition: border-color 0.3s ease;
        }

        .form-group select:focus,
        .form-group input:focus {
            border-color: #2a5298;
            outline: none;
            box-shadow: 0 0 5px rgba(42, 82, 152, 0.2);
        }

        .btn {
            padding: 10px 20px;
            background: #2a5298;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background: #1e3c72;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            background: #fff;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #2a5298;
            color: #fff;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 12px;
        }

        td {
            background: #fff;
            color: #555;
        }

        tr:hover td {
            background: #f5f5f5;
        }

        td form {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        td input[type="text"],
        td select {
            padding: 8px;
            font-size: 13px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 120px;
        }

        td select {
            width: 140px;
        }

        .game-footer {
            background: #f1f1f1;
            padding: 15px;
            text-align: center;
            border-top: 1px solid #ddd;
        }

        .game-footer p {
            font-size: 12px;
            color: #777;
        }

        #toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .toast {
            background: #28a745;
            color: #fff;
            padding: 10px 20px;
            margin-bottom: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .toast.show {
            opacity: 1;
        }

        @media (max-width: 768px) {
            .manage-wrapper {
                margin: 10px;
            }
            .manage-container {
                padding: 15px;
            }
            table {
                display: block;
                width: 100%;
                overflow-x: auto;
            }
            thead {
                display: none; /* Hide header on small screens */
            }
            tbody, tr, td {
                display: block;
                width: 100%;
            }
            tr {
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 5px;
                background: #fff;
                box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
            }
            td {
                padding: 10px;
                border-bottom: none;
                position: relative;
                text-align: left;
            }
            td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #2a5298;
                display: block;
                margin-bottom: 5px;
                font-size: 12px;
                text-transform: uppercase;
            }
            td form {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }
            td input[type="text"],
            td select {
                width: 100%;
                max-width: none;
            }
            td .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="manage-wrapper">
        <header class="manage-header">
            <h1>Manage Words</h1>
        </header>
        <div class="manage-container">
            <div class="manage-content">
                <a href="index.php?action=professor_dashboard" class="btn">Back to Dashboard</a>
                <h2>Add New Word</h2>
                <form method="POST" action="index.php?action=professor_create_word" class="form-group">
                    <label for="word">Word:</label>
                    <input type="text" name="word" id="word" required>
                    <label for="category_id">Category:</label>
                    <select name="category_id" id="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn">Add Word</button>
                </form>

                <h2>Your Words</h2>
                <form method="GET" action="index.php" class="form-group">
                    <input type="hidden" name="action" value="professor_manage_words">
                    <label for="category_filter">Filter by Category:</label>
                    <select name="category_filter" id="category_filter" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo $categoryFilter == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo $category['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Word</th>
                            <th>Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $counter = 1;
                        foreach ($words as $word): ?>
                            <tr>
                                <td data-label="No."><?php echo $counter++; ?></td>
                                <td data-label="Word"><?php echo htmlspecialchars($word['word']); ?></td>
                                <td data-label="Category"><?php echo htmlspecialchars($word['category_name']); ?></td>
                                <td data-label="Actions">
                                    <form method="POST" action="index.php?action=professor_update_word" style="display:inline;">
                                        <input type="hidden" name="word_id" value="<?php echo $word['id']; ?>">
                                        <input type="hidden" name="category_filter" value="<?php echo $categoryFilter; ?>">
                                        <input type="text" name="word" value="<?php echo htmlspecialchars($word['word']); ?>" required>
                                        <select name="category_id" required>
                                            <option value="">Select Category</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?php echo $category['id']; ?>" <?php echo $category['id'] == $word['category_id'] ? 'selected' : ''; ?>>
                                                    <?php echo $category['name']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn">Update</button>
                                    </form>
                                    <a href="index.php?action=professor_delete_word&word_id=<?php echo $word['id']; ?>&category_filter=<?php echo $categoryFilter; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div id="toast-container"></div>
        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>

    <script>
        function showToast(message) {
            const toastContainer = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.textContent = message;
            toastContainer.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('show');
            }, 100);

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 500);
            }, 3000);
        }

        // Check if the URL indicates an update was made
        <?php if (isset($_GET['updated']) && $_GET['updated'] == 'true'): ?>
            showToast('Word updated successfully!');
        <?php endif; ?>
    </script>
</body>
</html>