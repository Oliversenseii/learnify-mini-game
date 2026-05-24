<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professor Dashboard</title>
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

        .dashboard-wrapper {
            width: 100%;
            max-width: 1200px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .dashboard-header {
            background: #2a5298;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .dashboard-header h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .nav-bar {
            background: #f1f1f1;
            padding: 10px 0;
            display: flex;
            justify-content: center;
            gap: 20px;
            border-bottom: 1px solid #ddd;
        }

        .nav-bar a {
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            color: #2a5298;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .nav-bar a:hover,
        .nav-bar a.active {
            background: #2a5298;
            color: #fff;
        }

        .dashboard-content {
            padding: 30px;
            flex: 1;
            display: none;
        }

        .dashboard-content.active {
            display: block;
        }

        h2 {
            font-size: 20px;
            color: #2a5298;
            margin-bottom: 20px;
            font-weight: 500;
            text-align: center;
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

        table {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border-collapse: collapse;
            font-size: 14px;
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

        @media (max-width: 768px) {
            .nav-bar {
                flex-direction: column;
                align-items: center;
                gap: 10px;
            }
            .dashboard-content {
                padding: 15px;
            }
            table {
                font-size: 12px;
            }
            .form-group select,
            .form-group input {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <header class="dashboard-header">
            <h1>Professor Dashboard</h1>
        </header>
        <nav class="nav-bar">
            <a href="#" data-section="game-codes" <?php echo (!isset($_GET['section']) || $_GET['section'] === 'game-codes') ? 'class="active"' : ''; ?>>Game Codes</a>
            <a href="#" data-section="student-progress" <?php echo (isset($_GET['section']) && $_GET['section'] === 'student-progress') ? 'class="active"' : ''; ?>>Student Progress</a>
            <a href="#" data-section="level-progress" <?php echo (isset($_GET['section']) && $_GET['section'] === 'level-progress') ? 'class="active"' : ''; ?>>Level Progress</a>
            <a href="index.php?action=professor_manage_words">Manage Words</a>
        </nav>
        <div class="dashboard-content <?php echo (!isset($_GET['section']) || $_GET['section'] === 'game-codes') ? 'active' : ''; ?>" id="game-codes">
            <h2>Generate Game Code</h2>
            <form method="POST" action="index.php?action=generate_code" class="form-group">
                <label for="category_id">Select Category:</label>
                <select name="category_id" id="category_id">
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn">Generate Code</button>
            </form>

            <h2>Your Game Codes</h2>
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Students Played</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gameCodes as $code): ?>
                        <tr>
                            <td><?php echo $code['code']; ?></td>
                            <td><?php echo $code['category_name']; ?></td>
                            <td><?php echo $code['students_played']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="dashboard-content <?php echo (isset($_GET['section']) && $_GET['section'] === 'student-progress') ? 'active' : ''; ?>" id="student-progress">
            <h2>Student Progress</h2>
            <form method="GET" action="index.php" class="form-group">
                <input type="hidden" name="action" value="professor_dashboard">
                <input type="hidden" name="section" value="student-progress">
                <label for="game_code">Filter by Game Code:</label>
                <select name="game_code" id="game_code" onchange="this.form.submit()">
                    <option value="">All</option>
                    <?php foreach ($gameCodes as $code): ?>
                        <option value="<?php echo $code['code']; ?>" <?php echo $selectedCode == $code['code'] ? 'selected' : ''; ?>>
                            <?php echo $code['code']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Time Taken</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($studentProgress as $progress): ?>
                        <tr>
                            <td><?php echo $progress['student_name']; ?></td>
                            <td><?php echo $progress['student_email']; ?></td>
                            <td><?php echo $progress['end_time'] ? substr($progress['time_taken'], 0, 8) : 'N/A'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="dashboard-content <?php echo (isset($_GET['section']) && $_GET['section'] === 'level-progress') ? 'active' : ''; ?>" id="level-progress">
            <h2>Student Level Progress</h2>
            <table>
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Levels Completed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($studentLevelProgress as $email => $levels): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($email); ?></td>
                            <td><?php echo count($levels); ?>/50</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>

    <script>
        document.querySelectorAll('.nav-bar a').forEach(link => {
            link.addEventListener('click', function(e) {
                // Only handle clicks for in-page navigation (not Manage Words)
                if (!this.href.includes('professor_manage_words')) {
                    e.preventDefault();
                    const section = this.getAttribute('data-section');
                    document.querySelectorAll('.dashboard-content').forEach(content => {
                        content.classList.remove('active');
                    });
                    document.getElementById(section).classList.add('active');
                    document.querySelectorAll('.nav-bar a').forEach(nav => {
                        nav.classList.remove('active');
                    });
                    this.classList.add('active');
                    // Update URL without reloading
                    history.pushState({}, '', `index.php?action=professor_dashboard&section=${section}`);
                }
            });
        });

        // Ensure the correct section is active on page load
        window.addEventListener('load', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const section = urlParams.get('section') || 'game-codes';
            document.querySelectorAll('.dashboard-content').forEach(content => {
                content.classList.remove('active');
            });
            document.getElementById(section).classList.add('active');
            document.querySelectorAll('.nav-bar a').forEach(nav => {
                nav.classList.remove('active');
                if (nav.getAttribute('data-section') === section) {
                    nav.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>