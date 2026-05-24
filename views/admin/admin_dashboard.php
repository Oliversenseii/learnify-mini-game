<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Word Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fa;
            line-height: 1.6;
            font-size: 16px;
        }

        .game-wrapper {
            max-width: 100%;
            margin: 0 auto;
            padding: 2rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .game-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .game-header h1 {
            font-size: clamp(1.8rem, 5vw, 2.2rem);
            color: #2c3e50;
        }

        .game-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            flex: 1;
        }

        .game-content h2 {
            font-size: clamp(1.4rem, 4vw, 1.8rem);
            color: #2c3e50;
            margin-bottom: 1.5rem;
        }

        /* Admin Table Styling */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
            font-size: clamp(0.85rem, 2.5vw, 0.95rem);
        }

        .admin-table th,
        .admin-table td {
            padding: clamp(0.8rem, 2vw, 1rem) clamp(0.8rem, 2vw, 1.2rem);
            text-align: left;
            border: 1px solid #e0e0e0;
            word-break: break-word;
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
            gap: 0.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* General Button Styling */
        .btn, .edit-btn, .delete-btn, .manage-btn {
            display: inline-block;
            padding: clamp(0.5rem, 1.5vw, 0.6rem) clamp(0.8rem, 2vw, 1rem);
            font-size: clamp(0.75rem, 2vw, 0.85rem);
            font-weight: 500;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
            cursor: pointer;
            width: auto;
        }

        .btn {
            background-color: #3498db;
            color: #fff;
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        .btn:hover {
            background-color: #2980b9;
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

        /* Manage Words Button */
        .manage-btn {
            background-color: #f39c12;
            color: #fff;
        }

        .manage-btn:hover {
            background-color: #e67e22;
        }

        /* Pagination Styling */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .pagination a {
            padding: clamp(0.5rem, 1.5vw, 0.6rem) clamp(0.8rem, 2vw, 1rem);
            text-decoration: none;
            color: #2c3e50;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            transition: all 0.3s ease;
            font-size: clamp(0.75rem, 2vw, 0.85rem);
        }

        .pagination a:hover {
            background-color: #3498db;
            color: #fff;
            border-color: #3498db;
        }

        .pagination a.active {
            background-color: #3498db;
            color: #fff;
            border-color: #3498db;
            cursor: default;
        }

        .pagination a.disabled {
            color: #ccc;
            cursor: not-allowed;
            background-color: #f9f9f9;
            border-color: #ddd;
        }

        /* Toast Notification Styling */
        .toast-container {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1000;
            min-width: clamp(150px, 30vw, 250px);
        }

        .toast {
            background-color: #2ecc71;
            color: #fff;
            padding: clamp(0.8rem, 2vw, 1rem);
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            margin-bottom: 0.5rem;
            opacity: 0;
            transform: translateY(-20px);
            transition: opacity 0.3s ease, transform 0.3s ease;
            font-size: clamp(0.75rem, 2vw, 0.85rem);
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Footer Styling */
        .game-footer {
            text-align: center;
            padding: 1.5rem 0;
            color: #7f8c8d;
            font-size: clamp(0.75rem, 2vw, 0.85rem);
        }

        @media (max-width: 1024px) {
            .game-wrapper {
                padding: 1.5rem;
            }

            .game-container {
                padding: 1.2rem;
            }

            .admin-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            .action-buttons {
                flex-direction: row;
                gap: 0.4rem;
            }

            .btn, .edit-btn, .delete-btn, .manage-btn {
                padding: clamp(0.4rem, 1.2vw, 0.5rem) clamp(0.6rem, 1.8vw, 0.8rem);
                font-size: clamp(0.7rem, 1.8vw, 0.8rem);
            }
        }

        @media (max-width: 768px) {
            .game-wrapper {
                padding: 1rem;
            }

            .game-container {
                padding: 1rem;
            }

            .game-header h1 {
                font-size: clamp(1.6rem, 4.5vw, 2rem);
            }

            .game-content h2 {
                font-size: clamp(1.2rem, 3.5vw, 1.5rem);
            }

            .admin-table th,
            .admin-table td {
                padding: clamp(0.6rem, 1.5vw, 0.8rem) clamp(0.6rem, 1.5vw, 0.8rem);
                font-size: clamp(0.7rem, 2vw, 0.8rem);
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn, .edit-btn, .delete-btn, .manage-btn {
                width: 100%;
                max-width: 200px;
                padding: clamp(0.4rem, 1.2vw, 0.5rem) clamp(0.6rem, 1.8vw, 0.8rem);
            }

            .pagination a {
                padding: clamp(0.4rem, 1.2vw, 0.5rem) clamp(0.6rem, 1.8vw, 0.8rem);
                font-size: clamp(0.7rem, 1.8vw, 0.8rem);
            }

            .toast-container {
                top: 0.5rem;
                right: 0.5rem;
                min-width: clamp(120px, 25vw, 200px);
            }

            .toast {
                padding: clamp(0.6rem, 1.5vw, 0.8rem);
                font-size: clamp(0.7rem, 1.8vw, 0.8rem);
            }
        }

        @media (max-width: 480px) {
            .game-wrapper {
                padding: 0.5rem;
            }

            .game-container {
                padding: 0.5rem;
                border-radius: 5px;
            }

            .game-header h1 {
                font-size: clamp(1.4rem, 4vw, 1.8rem);
            }

            .game-content h2 {
                font-size: clamp(1.1rem, 3vw, 1.3rem);
            }

            .admin-table th,
            .admin-table td {
                padding: clamp(0.4rem, 1vw, 0.6rem) clamp(0.4rem, 1vw, 0.6rem);
                font-size: clamp(0.65rem, 1.8vw, 0.75rem);
            }

            .action-buttons {
                gap: 0.3rem;
            }

            .btn, .edit-btn, .delete-btn, .manage-btn {
                padding: clamp(0.3rem, 1vw, 0.4rem) clamp(0.5rem, 1.5vw, 0.6rem);
                font-size: clamp(0.65rem, 1.8vw, 0.75rem);
                max-width: 100%;
            }

            .pagination {
                gap: 0.3rem;
            }

            .pagination a {
                padding: clamp(0.3rem, 1vw, 0.4rem) clamp(0.5rem, 1.5vw, 0.6rem);
                font-size: clamp(0.65rem, 1.8vw, 0.75rem);
            }

            .toast-container {
                top: 0.3rem;
                right: 0.3rem;
                min-width: clamp(100px, 20vw, 150px);
            }

            .toast {
                padding: clamp(0.4rem, 1vw, 0.6rem);
                font-size: clamp(0.65rem, 1.8vw, 0.75rem);
            }

            .game-footer {
                font-size: clamp(0.65rem, 1.8vw, 0.75rem);
                padding: 1rem 0;
            }
        }

        @media (max-width: 320px) {
            .game-wrapper {
                padding: 0.3rem;
            }

            .admin-table th,
            .admin-table td {
                padding: 0.3rem;
                font-size: 0.6rem;
            }

            .btn, .edit-btn, .delete-btn, .manage-btn {
                padding: 0.3rem 0.5rem;
                font-size: 0.6rem;
            }

            .pagination a {
                padding: 0.3rem 0.5rem;
                font-size: 0.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Admin Dashboard</h1>
        </header>
        <div class="game-container">
            <div class="game-content">
                <div class="grid-container">
                    <!-- Toast Container -->
                    <div class="toast-container" id="toastContainer"></div>

                    <h2>Manage Levels</h2>
                    <a href="index.php?action=create_level" class="btn">Create New Level</a>
                    <table border="1" class="admin-table">
                        <thead>
                            <tr>
                                <th>Level Number</th>
                                <th>Category</th>
                                <th>Words</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Pagination for levels
                            $items_per_page = 21;
                            $total_levels = count($levels);
                            $total_pages_levels = ceil($total_levels / $items_per_page);
                            $current_page_levels = isset($_GET['page_levels']) ? max(1, min((int)$_GET['page_levels'], $total_pages_levels)) : 1;
                            $offset_levels = ($current_page_levels - 1) * $items_per_page;
                            $paged_levels = array_slice($levels, $offset_levels, $items_per_page);

                            if (empty($paged_levels)):
                            ?>
                                <tr>
                                    <td colspan="4">No levels found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($paged_levels as $level): ?>
                                    <tr>
                                        <td><?php echo isset($level['level_number']) ? htmlspecialchars($level['level_number']) : 'N/A'; ?></td>
                                        <td><?php echo isset($level['Category']) ? htmlspecialchars($level['Category']) : 'N/A'; ?></td>
                                        <td><?php echo isset($level['words']) ? htmlspecialchars(implode(', ', $level['words'])) : 'N/A'; ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="index.php?action=update_level&id=<?php echo htmlspecialchars($level['id']); ?>" class="edit-btn">Edit</a>
                                                <a href="index.php?action=delete_level&id=<?php echo htmlspecialchars($level['id']); ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <!-- Levels Pagination -->
                    <?php if ($total_pages_levels > 1): ?>
                        <div class="pagination">
                            <?php if ($current_page_levels > 1): ?>
                                <a href="index.php?action=admin_dashboard&page_levels=<?php echo $current_page_levels - 1; ?>">Previous</a>
                            <?php else: ?>
                                <a class="disabled">Previous</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_pages_levels; $i++): ?>
                                <a href="index.php?action=admin_dashboard&page_levels=<?php echo $i; ?>" <?php echo $i === $current_page_levels ? 'class="active"' : ''; ?>><?php echo $i; ?></a>
                            <?php endfor; ?>

                            <?php if ($current_page_levels < $total_pages_levels): ?>
                                <a href="index.php?action=admin_dashboard&page_levels=<?php echo $current_page_levels + 1; ?>">Next</a>
                            <?php else: ?>
                                <a class="disabled">Next</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <h2>Manage Categories</h2>
                    <a href="index.php?action=create_category" class="btn">Create New Category</a>
                    <table border="1" class="admin-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Strand</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Pagination for categories
                            $total_categories = count($categories);
                            $total_pages_categories = ceil($total_categories / $items_per_page);
                            $current_page_categories = isset($_GET['page_categories']) ? max(1, min((int)$_GET['page_categories'], $total_pages_categories)) : 1;
                            $offset_categories = ($current_page_categories - 1) * $items_per_page;
                            $paged_categories = array_slice($categories, $offset_categories, $items_per_page);

                            if (empty($paged_categories)):
                            ?>
                                <tr>
                                    <td colspan="3">No categories found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($paged_categories as $category): ?>
                                    <tr>
                                        <td><?php echo isset($category['name']) ? htmlspecialchars($category['name']) : 'N/A'; ?></td>
                                        <td><?php echo isset($category['strand']) ? htmlspecialchars($category['strand']) : 'N/A'; ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="index.php?action=manage_words&category_id=<?php echo htmlspecialchars($category['id']); ?>" class="manage-btn">Manage Words</a>
                                                <a href="index.php?action=update_category&id=<?php echo htmlspecialchars($category['id']); ?>" class="edit-btn">Edit</a>
                                                <a href="index.php?action=delete_category&id=<?php echo htmlspecialchars($category['id']); ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <!-- Categories Pagination -->
                    <?php if ($total_pages_categories > 1): ?>
                        <div class="pagination">
                            <?php if ($current_page_categories > 1): ?>
                                <a href="index.php?action=admin_dashboard&page_categories=<?php echo $current_page_categories - 1; ?>">Previous</a>
                            <?php else: ?>
                                <a class="disabled">Previous</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_pages_categories; $i++): ?>
                                <a href="index.php?action=admin_dashboard&page_categories=<?php echo $i; ?>" <?php echo $i === $current_page_categories ? 'class="active"' : ''; ?>><?php echo $i; ?></a>
                            <?php endfor; ?>

                            <?php if ($current_page_categories < $total_pages_categories): ?>
                                <a href="index.php?action=admin_dashboard&page_categories=<?php echo $current_page_categories + 1; ?>">Next</a>
                            <?php else: ?>
                                <a class="disabled">Next</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <a href="index.php?action=admin_logout" class="btn">Logout</a>
                </div>
            </div>
        </div>
        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>

    <script>
        function showToast(message) {
            const toastContainer = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.textContent = message;
            toastContainer.appendChild(toast);

            // Show the toast
            setTimeout(() => {
                toast.classList.add('show');
            }, 100);

            // Hide the toast after 3 seconds
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 3000);
        }

        // Check for success message in session
        <?php if (isset($_SESSION['success_message'])): ?>
            showToast("<?php echo htmlspecialchars($_SESSION['success_message']); ?>");
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>
    </script>
</body>
</html>