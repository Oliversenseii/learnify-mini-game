<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Info</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: url('https://www.transparenttextures.com/patterns/cubes.png'), linear-gradient(135deg, #f0e4ff, #d9e7ff);
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .game-wrapper {
            width: 100%;
            max-width: 1200px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .game-header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
            border-bottom: 4px solid #3498db;
        }

        .game-header h1 {
            font-size: clamp(24px, 5vw, 32px);
            font-weight: 600;
        }

        .game-container {
            padding: 30px;
        }

        .game-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .leaderboard-container h2 {
            font-size: clamp(20px, 4vw, 26px);
            color: #2c3e50;
            margin-bottom: 20px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #f8f9fa;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        thead {
            background: #3498db;
            color: white;
        }

        th {
            padding: 12px;
            font-weight: 600;
            font-size: clamp(14px, 3.5vw, 16px);
            text-align: center;
        }

        tbody tr {
            border-bottom: 1px solid #ecf0f1;
            transition: background 0.3s ease;
        }

        tbody tr:hover {
            background: #ecf0f1;
        }

        td {
            padding: 12px;
            font-size: clamp(14px, 3vw, 16px);
            color: #2c3e50;
            text-align: center;
        }

        /* Align Name column to the left */
        td:nth-child(2) {
            text-align: left;
        }

        .grid-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .grid-container h2 {
            font-size: clamp(20px, 4vw, 26px);
            color: #2c3e50;
            margin-bottom: 20px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
        }

        .error {
            color: #e74c3c;
            font-size: clamp(14px, 3vw, 16px);
            margin-bottom: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-group label {
            font-size: clamp(14px, 3.5vw, 16px);
            color: #2c3e50;
            font-weight: 500;
        }

        .form-group input {
            padding: 10px;
            font-size: clamp(14px, 3vw, 16px);
            border: 1px solid #bdc3c7;
            border-radius: 8px;
            background: #ecf0f1;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            border-color: #3498db;
            outline: none;
        }

        .btn {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: clamp(14px, 3.5vw, 16px);
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .game-footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 10px;
            font-size: clamp(12px, 3vw, 14px);
        }

        @media (max-width: 768px) {
            .game-wrapper {
                max-width: 100%;
                padding: 15px;
            }
            .game-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .game-header {
                padding: 15px;
            }
        }

        @media (max-width: 480px) {
            .game-wrapper {
                padding: 10px;
            }
            .game-header {
                padding: 10px;
            }
            .game-container {
                padding: 15px;
            }
            th, td {
                font-size: 14px;
            }
            .leaderboard-container h2, .grid-container h2 {
                font-size: 20px;
            }
            .form-group label, .form-group input {
                font-size: 14px;
            }
            .btn {
                padding: 8px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Word Search Challenge</h1>
        </header>
        <div class="game-container">
            <div class="game-content">
                <div class="leaderboard-container">
                    <h2>Leaderboard</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Name</th>
                                <th>Time</th>
                                <th>Stars</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $currentCategory = $category_name;
                            $filteredLeaderboard = array_filter($leaderboard, function($entry) use ($currentCategory) {
                                return $entry['category_name'] === $currentCategory;
                            });
                            $filteredLeaderboard = array_values($filteredLeaderboard);
                            
                            foreach ($filteredLeaderboard as $index => $entry): 
                                $rank = $index + 1;
                                if ($rank == 1) {
                                    $rankDisplay = "🥇";
                                } elseif ($rank == 2) {
                                    $rankDisplay = "🥈";
                                } elseif ($rank == 3) {
                                    $rankDisplay = "🥉";
                                } else {
                                    $rankDisplay = $rank;
                                }

                                $timeStr = substr($entry['time_taken'], 0, 8);
                                list($hours, $minutes, $seconds) = explode(':', $timeStr);
                                $totalSeconds = ($hours * 3600) + ($minutes * 60) + $seconds;

                                if ($totalSeconds <= 90) {
                                    $stars = "⭐⭐⭐";
                                } elseif ($totalSeconds <= 180) {
                                    $stars = "⭐⭐";
                                } else {
                                    $stars = "⭐";
                                }
                            ?>
                                <tr>
                                    <td><?php echo $rankDisplay; ?></td>
                                    <td><?php echo htmlspecialchars($entry['student_name']); ?></td>
                                    <td><?php echo $timeStr; ?></td>
                                    <td><?php echo $stars; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="grid-container">
                    <h2>Enter Your Information</h2>
                    <?php if (isset($error)): ?>
                        <p class="error"><?php echo $error; ?></p>
                    <?php endif; ?>
                    <form method="POST" action="index.php?action=student_info" class="form-group">
                        <input type="hidden" name="game_code_id" value="<?php echo htmlspecialchars($game_code_id); ?>">
                        <label>Name:</label>
                        <input type="text" name="student_name" required><br>
                        <label>Email:</label>
                        <input type="email" name="student_email" required><br>
                        <label>Password:</label>
                        <input type="password" name="password" required><br>
                        <button type="submit" class="btn">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>