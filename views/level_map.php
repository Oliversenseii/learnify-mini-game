<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Level Map - Word Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; background: url('https://www.transparenttextures.com/patterns/cubes.png'), linear-gradient(135deg, #f0e4ff, #d9e7ff); background-size: cover; font-family: 'Poppins', sans-serif; min-height: 100vh; display: flex; flex-direction: column; align-items: center; overflow-y: auto; }
        .game-wrapper { width: 100%; max-width: 1200px; padding: 20px; text-align: center; flex: 1; }
        .game-header {background: #2c3e50; color: white; border-bottom: 4px solid #3498db; padding: 15px 20px; width: 100%; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); border-radius: 10px; margin-bottom: 20px; position: relative; display: flex; justify-content: space-between; align-items: center; }
        .game-header h1 { font-size: clamp(24px, 5vw, 32px); color: white; margin: 0; font-weight: 700; }
        .header-buttons { display: flex; gap: 10px; }
        .mechanics-btn, .badges-btn { background: #3498db; color: white; padding: 8px 15px; border-radius: 8px; font-size: clamp(12px, 3vw, 14px); font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 5px; transition: background 0.3s ease; }
        .mechanics-btn:hover, .badges-btn:hover { background: #2980b9; }
        .mechanics-btn i, .badges-btn i { font-size: clamp(16px, 4vw, 20px); }
        
        /* Progress Bar Styles */
        .progress-container { width: 100%; max-width: 800px; margin: 20px auto; position: relative; display: flex; flex-direction: column; align-items: center; }
        .progress-bar { width: 100%; height: 20px; background: #e0e0e0; border-radius: 10px; overflow: hidden; position: relative; box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1); }
        .progress-fill { height: 100%; background: linear-gradient(90deg, #3498db, #2ecc71); border-radius: 10px; transition: width 1s ease-in-out; position: relative; overflow: hidden; }
        .progress-fill::after { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(45deg, rgba(255, 255, 255, 0.2) 25%, transparent 25%, transparent 50%, rgba(255, 255, 255, 0.2) 50%, rgba(255, 255, 255, 0.2) 75%, transparent 75%, transparent); background-size: 20px 20px; animation: move 2s linear infinite; }
        @keyframes move { 0% { background-position: 0 0; } 100% { background-position: 20px 20px; } }
        .progress-label { font-size: clamp(14px, 3vw, 16px); color: #2c3e50; font-weight: 600; margin-top: 10px; text-align: center; }
        .timeline { width: 100%; display: flex; justify-content: space-between; margin-top: 15px; position: relative; }
        .timeline::before { content: ''; position: absolute; top: 15px; left: 0; width: 100%; height: 2px; background: #bdc3c7; z-index: 1; }
        .timeline-point { width: 30px; height: 30px; background: #bdc3c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; color: white; font-weight: 600; position: relative; z-index: 2; transition: all 0.3s ease; }
        .timeline-point.completed { background: #2ecc71; box-shadow: 0 0 10px rgba(46, 204, 113, 0.5); }
        .timeline-point.current { background: #3498db; transform: scale(1.2); box-shadow: 0 0 15px rgba(52, 152, 219, 0.7); }
        .timeline-point span { position: absolute; bottom: -25px; font-size: 12px; color: #2c3e50; white-space: nowrap; }

        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); justify-content: center; align-items: center; z-index: 1000; }
        .modal-content { background: rgba(255, 255, 255, 0.95); padding: clamp(10px, 3vw, 20px); border-radius: 12px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3); width: 90%; max-width: clamp(300px, 80vw, 600px); text-align: center; position: relative; max-height: 90vh; overflow-y: auto; }
        .modal-content h3 { font-size: clamp(16px, 4vw, 20px); color: #2c3e50; margin-bottom: 15px; font-weight: 600; }
        .modal-content h4 { font-size: clamp(14px, 3.5vw, 18px); color: #2c3e50; margin: 20px 0 10px; font-weight: 600; }
        .modal-content p { font-size: clamp(12px, 3vw, 16px); color: #7f8c8d; margin: 5px 0 15px 0; }
        .direction-list, .stars-list { display: flex; justify-content: space-around; gap: clamp(10px, 2vw, 20px); margin-bottom: 15px; flex-wrap: wrap; }
        .direction-item, .star-item { display: flex; flex-direction: column; align-items: center; flex: 1; min-width: 300px; max-width: 33%; }
        .direction-item img { width: clamp(480px, 20vw, 150px); height: clamp(150px, 15vw, 100px); object-fit: contain; margin-bottom: 10px; }
        .direction-item span, .star-item span { font-size: clamp(10px, 2.5vw, 14px); color: #2c3e50; text-align: center; line-height: 1.2; }
        .star-item .stars { font-size: clamp(16px, 4vw, 20px); color: #f1c40f; margin-bottom: 5px; }
        .badge-list { display: flex; flex-direction: column; gap: 20px; margin: 20px 0; }
        .badge-item { display: flex; flex-direction: column; align-items: center; }
        .badge-item .emoji { font-size: 90px; margin-bottom: 10px; }
        .badge-item span { font-size: 26px; color: #2c3e50; }
        .phase-stars { font-size: clamp(26px, 4vw, 20px); color: #f1c40f; margin-top: -20px;}
        .phase-stars:empty::before { content: '🔒'; color: #7f8c8d; }
        .close-btn { position: absolute; top: 10px; right: 10px; font-size: clamp(20px, 5vw, 24px); color: #2c3e50; cursor: pointer; background: none; border: none; padding: 0; }
        .level-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin: 15px 0; padding: 15px; background: rgba(255, 255, 255, 0.85); border-radius: 15px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); }
        .level-box { background-color: red; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); transition: transform 0.3s ease, box-shadow 0.3s ease; display: flex; flex-direction: column; align-items: center; padding: 10px; position: relative; min-height: 180px; }
        .level-box.unlocked { background: #ffffff; cursor: pointer; }
        .level-box.locked { background: #e0e0e0; cursor: not-allowed; opacity: 0.7; }
        .level-box.current { background: #f0f8ff; cursor: pointer; border: 2px solid #3498db; box-shadow: 0 0 10px rgba(52, 152, 219, 0.5); }
        .level-box.unlocking { animation: unlockAnimation 1s ease-in-out forwards; }
        @keyframes unlockAnimation { 0% { transform: scale(0.5); opacity: 0; background: #e0e0e0; } 50% { transform: scale(1.2); opacity: 1; background: #ffd700; } 100% { transform: scale(1); opacity: 1; background: #ffffff; } }
        .level-box.unlocked:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15); }
        .level-box.current:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(52, 152, 219, 0.7); }
        .level-image { width: 100%; height: 120px; object-fit: cover; border-radius: 8px; margin-bottom: 8px; }
        .level-number { border-top: 1px solid #2c3e50; padding-top: 8px; width: 100%; font-size: clamp(14px, 4vw, 18px); font-weight: 600; color: #2c3e50; margin: 5px 0; }
        .level-category { font-size: clamp(10px, 3vw, 14px); font-weight: 400; color: #7f8c8d; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 5px; word-wrap: break-word; max-width: 100%; text-align: center; }
        .level-stars { font-size: clamp(30px, 2vw, 16px); color: #f1c40f; margin-top: 1px; }
        .status-indicator { position: absolute; top: 8px; right: 8px; width: 20px; height: 20px; border-radius: 50%; background: #2ecc71; display: flex; align-items: center; justify-content: center; color: white; font-size: 10px; font-weight: 600; }
        .level-box.locked .status-indicator { background: #bdc3c7; }
        .level-box.current .status-indicator { background: #3498db; }
        .info-icon { position: absolute; top: 8px; left: 8px; width: 20px; height: 20px; background: #3498db; border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 12px; transition: background 0.3s ease; text-decoration: none; }
        .info-icon:hover { background: #2980b9; }
        .back-btn-container { margin: 20px 0; }
        .btn { display: inline-block; padding: 8px 15px; background: #3498db; color: white; text-decoration: none; border-radius: 8px; font-size: clamp(14px, 3.5vw, 16px); font-weight: 500; transition: background 0.3s ease; }
        .btn:hover { background: #2980b9; }
        .pagination { margin: 20px 0; display: flex; justify-content: center; align-items: center; gap: 10px; flex-wrap: wrap; }
        .pagination a { padding: 8px 12px; background: #ecf0f1; color: #2c3e50; text-decoration: none; border-radius: 5px; font-size: clamp(12px, 3vw, 14px); transition: background 0.3s ease; }
        .pagination a:hover { background: #dcdcdc; }
        .pagination a.active { background: #3498db; color: white; }
        .pagination a.disabled { background: #bdc3c7; color: #7f8c8d; cursor: not-allowed; pointer-events: none; }
        .game-footer {background: #2c3e50; padding: 10px 20px; width: 100%; box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1); border-radius: 10px 10px 0 0; margin-top: auto; }
        .game-footer p { font-size: clamp(12px, 3vw, 14px); color: white; margin: 0; }
        .current-level-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 2000; justify-content: center; align-items: center; }
        .current-level-modal-content { background: #fff; padding: 20px; border-radius: 15px; width: 90%; max-width: 500px; text-align: center; box-shadow: 0 5px 25px rgba(0, 0, 0, 0.3); }
        .current-level-modal-content img { width: 100%; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 15px; }
        .current-level-modal-content h3 { font-size: 24px; color: #2c3e50; margin: 0 0 10px; }
        .current-level-modal-content p { font-size: 16px; color: #7f8c8d; margin: 0 0 15px; }
        .current-level-modal-content .stars { font-size: 20px; color: #f1c40f; margin-bottom: 15px; }
        .current-level-modal-content .play-btn { padding: 10px 20px; background: #3498db; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; transition: background 0.3s ease; }
        .current-level-modal-content .play-btn:hover { background: #2980b9; }
        /* Table Styles for Mechanics Modal */
        .badge-table { width: 100%; border-collapse: collapse; margin: 15px 0; font-size: clamp(12px, 3vw, 14px); color: #2c3e50; }
        .badge-table th, .badge-table td { padding: 10px; text-align: center; border: 1px solid #e0e0e0; }
        .badge-table th { background: #3498db; color: white; font-weight: 600; }
        .badge-table td { background: #f9f9f9; }
        .badge-table tr:nth-child(even) td { background: #ecf0f1; }
        .badge-table tr:hover td { background: #dfe6e9; }
        @media (max-width: 768px) { .game-wrapper { padding: 15px; } .level-grid { grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 10px; } .level-image { height: 100px; } .level-box { min-height: 160px; padding: 8px; } .game-header { padding: 10px 15px; } .direction-list, .stars-list { gap: 15px; } .direction-item, .star-item { max-width: 30%; } .header-buttons { flex-direction: column; gap: 5px; } .badge-table { font-size: clamp(11px, 2.5vw, 13px); } .badge-table th, .badge-table td { padding: 8px; } }
        @media (max-width: 480px) { .game-wrapper { padding: 10px; } .level-grid { grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 8px; padding: 10px; } .level-image { height: 80px; } .level-box { min-height: 140px; padding: 5px; } .status-indicator { width: 16px; height: 16px; font-size: 8px; top: 5px; right: 5px; } .game-header { padding: 8px 10px; flex-direction: column; align-items: flex-start; } .header-buttons { align-self: flex-end; } .back-btn-container { margin: 15px 0; } .btn { padding: 8px 16px; } .game-footer { padding: 8px 10px; } .modal-content { padding: 10px; } .direction-list, .stars-list { flex-direction: column; gap: 20px; } .direction-item, .star-item { max-width: 100%; min-width: 0; } .direction-item img { width: clamp(100px, 50vw, 200px); height: clamp(60px, 30vw, 120px); } .direction-item span, .star-item span { font-size: clamp(11px, 3vw, 13px); } .pagination a { padding: 6px 10px; } .badge-item .emoji { font-size: 40px; } .level-stars { font-size: 12px; } .star-item .stars { font-size: 16px; } .current-level-modal-content img { height: 150px; } .current-level-modal-content h3 { font-size: 20px; } .current-level-modal-content p { font-size: 14px; } .current-level-modal-content .play-btn { font-size: 14px; padding: 8px 16px; } .badge-table { font-size: clamp(10px, 2.5vw, 12px); } .badge-table th, .badge-table td { padding: 6px; } }
    </style>
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <a href="index.php?action=student" class="btn"><i class='bx bx-arrow-back'></i></a>
            <h1>Word Search Level Challenge</h1>
            <div class="header-buttons">
                <div class="mechanics-btn" onclick="openModal('mechanicsModal')">
                    <i class='bx bx-info-circle'></i> Mechanics
                </div>
                <div class="badges-btn" onclick="openModal('badgesModal')">
                    <i class='bx bx-award'></i> Badges
                </div>
            </div>
        </header>

        <div class="progress-container">
            <div class="progress-bar">
                <div class="progress-fill" id="progress-fill" style="width: <?php echo ($currentLevel / $totalLevels) * 100; ?>%;"></div>
            </div>
            <div class="progress-label">
                Level Progress: <?php echo $currentLevel; ?> / <?php echo $totalLevels; ?> (<?php echo round(($currentLevel / $totalLevels) * 100, 1); ?>%)
            </div>
            <div class="timeline">
                <?php
                $milestones = [1, 21, 42, 63, 84, 105, 126, 147, 168, 189, 210];
                foreach ($milestones as $milestone) {
                    $class = '';
                    if ($currentLevel > $milestone) {
                        $class = 'completed';
                    } elseif ($currentLevel == $milestone) {
                        $class = 'current';
                    }
                    echo "<div class='timeline-point $class'><span>Level $milestone</span>$milestone</div>";
                }
                ?>
            </div>
        </div><br>

        <div id="mechanicsModal" class="modal">
            <div class="modal-content">
                <button class="close-btn" onclick="closeModal('mechanicsModal')">×</button>
                <h3>How to Play</h3>
                <p>Find all the words hidden in the grid by selecting them with your mouse or finger. Words can be placed in the following directions:</p>
                <div class="direction-list">
                    <div class="direction-item">
                        <img src="views/images/horizontal.png" alt="Horizontal">
                        <span>Left to right or right to left across a row</span>
                    </div>
                    <div class="direction-item">
                        <img src="views/images/vertical.png" alt="Vertical">
                        <span>Top to bottom or bottom to top in a column</span>
                    </div>
                    <div class="direction-item">
                        <img src="views/images/diagonal.png" alt="Diagonal">
                        <span>Diagonally in any direction (top-left to bottom-right or bottom-right to top-left)</span>
                    </div>
                </div>
                <p>Click or tap the letters in the grid to select a word. When you find a word from the list, it will be highlighted, and you'll hear a sound effect. Complete all words to finish the level!</p>
                <hr>
                <h4>Earning Stars</h4>
                <p>Your performance on each level is rated with stars based on how quickly you complete it:</p>
                <div class="stars-list">
                    <div class="star-item">
                        <div class="stars">⭐⭐⭐</div>
                        <span>Finish in 1 minute & 30 seconds or less</span>
                    </div>
                    <div class="star-item">
                        <div class="stars">⭐⭐</div>
                        <span>Finish in 3 minutes or less</span>
                    </div>
                    <div class="star-item">
                        <div class="stars">⭐</div>
                        <span>Finish in more than 3 minutes</span>
                    </div>
                </div>
                <hr>
                <h4>Lessons After Levels</h4>
                <p>After finishing a level, you will unlock a lesson to learn more about the category and improve your skills.</p>
                <hr>
                <h4>Badge Progression</h4>
                <p>Earn badge ranks every 7 levels within each badge tier!</p>
                <table class="badge-table">
                    <thead>
                        <tr>
                            <th>Level Range</th>
                            <th>Badge Earned</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Levels 1 - 7</td>
                            <td>🔰 Beginner Ⅰ</td>
                        </tr>
                        <tr>
                            <td>Levels 8 - 14</td>
                            <td>🔰 Beginner Ⅱ</td>
                        </tr>
                        <tr>
                            <td>Levels 15 - 21</td>
                            <td>🔰 Beginner Ⅲ</td>
                        </tr>
                        <tr>
                            <td>Levels 22 - 28</td>
                            <td>⚜️ Intermediate Master Ⅰ</td>
                        </tr>
                        <tr>
                            <td>Levels 29 - 35</td>
                            <td>⚜️ Intermediate Master Ⅱ</td>
                        </tr>
                        <tr>
                            <td>Levels 36 - 42</td>
                            <td>⚜️ Intermediate Master Ⅲ</td>
                        </tr>
                        <tr>
                            <td>Levels 43 - 49</td>
                            <td>💠 Advanced Master Ⅰ</td>
                        </tr>
                        <tr>
                            <td>Levels 50 - 56</td>
                            <td>💠 Advanced Master Ⅱ</td>
                        </tr>
                        <tr>
                            <td>Levels 57 - 63</td>
                            <td>💠 Advanced Master Ⅲ</td>
                        </tr>
                        <tr>
                            <td>Levels 64 - 70</td>
                            <td>🔥 Expert Master Ⅰ</td>
                        </tr>
                        <tr>
                            <td>Levels 71 - 77</td>
                            <td>🔥 Expert Master Ⅱ</td>
                        </tr>
                        <tr>
                            <td>Levels 78 - 84</td>
                            <td>🔥 Expert Master Ⅲ</td>
                        </tr>
                        <tr>
                            <td>Levels 85 - 91</td>
                            <td>💎 Diamond Master Ⅰ</td>
                        </tr>
                        <tr>
                            <td>Levels 92 - 98</td>
                            <td>💎 Diamond Master Ⅱ</td>
                        </tr>
                        <tr>
                            <td>Levels 99 - 105</td>
                            <td>💎 Diamond Master Ⅲ</td>
                        </tr>
                        <tr>
                            <td>Levels 106 - 112</td>
                            <td>💎ᴠɪᴘ VIP Diamond Master Ⅰ</td>
                        </tr>
                        <tr>
                            <td>Levels 113 - 119</td>
                            <td>💎ᴠɪᴘ VIP Diamond Master Ⅱ</td>
                        </tr>
                        <tr>
                            <td>Levels 120 - 126</td>
                            <td>💎ᴠɪᴘ VIP Diamond Master Ⅲ</td>
                        </tr>
                        <tr>
                            <td>Levels 127 - 133</td>
                            <td>🎖️ Star Master Ⅰ</td>
                        </tr>
                        <tr>
                            <td>Levels 134 - 140</td>
                            <td>🎖️ Star Master Ⅱ</td>
                        </tr>
                        <tr>
                            <td>Levels 141 - 147</td>
                            <td>🎖️ Star Master Ⅲ</td>
                        </tr>
                        <tr>
                            <td>Levels 148 - 154</td>
                            <td>⚔️ Guardian Master Ⅰ</td>
                        </tr>
                        <tr>
                            <td>Levels 155 - 161</td>
                            <td>⚔️ Guardian Master Ⅱ</td>
                        </tr>
                        <tr>
                            <td>Levels 162 - 168</td>
                            <td>⚔️ Guardian Master Ⅲ</td>
                        </tr>
                        <tr>
                            <td>Levels 169 - 175</td>
                            <td>🥇 Gold Master Ⅰ</td>
                        </tr>
                        <tr>
                            <td>Levels 176 - 182</td>
                            <td>🥇 Gold Master Ⅱ</td>
                        </tr>
                        <tr>
                            <td>Levels 183 - 189</td>
                            <td>🥇 Gold Master Ⅲ</td>
                        </tr>
                        <tr>
                            <td>Levels 190 - 196</td>
                            <td>👑 King Master Ⅰ</td>
                        </tr>
                        <tr>
                            <td>Levels 197 - 203</td>
                            <td>👑 King Master Ⅱ</td>
                        </tr>
                        <tr>
                            <td>Levels 204 - 210</td>
                            <td>👑 King Master Ⅲ</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="badgesModal" class="modal">
            <div class="modal-content">
                <button class="close-btn" onclick="closeModal('badgesModal')">×</button>
                <h3>Your Current Badge</h3>
                <p>You earn a new badge every 21 levels with stars for every 7 levels!</p>
                <div class="badge-list">
                    <?php 
                    $badges = ['🔰', '⚜️', '💠', '🔥', '💎', '💎ᴠɪᴘ', '🎖️', '⚔️', '🥇', '👑'];
                    $badgeNames = ['Beginner', 'Intermediate Master', 'Advanced Master', 'Expert Master', 'Diamond Master', 'VIP Diamond Master', 'Star Master', 'Guardian Master', 'Gold Master', 'King Master'];
                    $badgeRanges = [
                        ['start' => 1, 'end' => 21],
                        ['start' => 22, 'end' => 42],
                        ['start' => 43, 'end' => 63],
                        ['start' => 64, 'end' => 84],
                        ['start' => 85, 'end' => 105],
                        ['start' => 106, 'end' => 126],
                        ['start' => 127, 'end' => 147],
                        ['start' => 148, 'end' => 168],
                        ['start' => 169, 'end' => 189],
                        ['start' => 190, 'end' => 210]
                    ];
                    
                    $currentBadgeIndex = 0;
                    foreach ($badgeRanges as $index => $range) {
                        if ($currentLevel >= $range['start'] && $currentLevel <= $range['end']) {
                            $currentBadgeIndex = $index;
                            break;
                        }
                    }
                    
                    $currentBadgeIndex = max(0, min($currentBadgeIndex, count($badges) - 1));
                    
                    $badgeStart = $badgeRanges[$currentBadgeIndex]['start'];
                    $levelsInBadge = $currentLevel - $badgeStart + 1;
                    
                    if ($levelsInBadge >= 15) {
                        $starCount = 3;
                        $rankSuffix = 'Ⅲ';
                    } elseif ($levelsInBadge >= 8) {
                        $starCount = 2;
                        $rankSuffix = 'Ⅱ';
                    } else {
                        $starCount = 1;
                        $rankSuffix = 'Ⅰ';
                    }
                    $stars = str_repeat('⭐', $starCount);
                    ?>
                    <div class="badge-item">
                        <div class="emoji"><?php echo $badges[$currentBadgeIndex]; ?></div>
                        <div class="phase-stars"><?php echo $stars; ?></div>
                        <span><?php echo $badgeNames[$currentBadgeIndex] . ' ' . $rankSuffix; ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="level-grid" id="level-grid">
            <?php for ($i = $startLevel; $i <= $endLevel; $i++): ?>
                <?php $levelData = $levelsData[$i] ?? []; ?>
                <div class="level-box 
                    <?php 
                        if ($i < $currentLevel) {
                            echo 'unlocked';
                        } elseif ($i === $currentLevel) {
                            echo 'current';
                        } else {
                            echo 'locked';
                        }
                    ?>"
                    data-level="<?php echo $i; ?>"
                    <?php if ($i <= $currentLevel): ?>
                        onclick="window.location.href='index.php?action=level_game&level=<?php echo $i; ?>'"
                    <?php endif; ?>>
                    <?php if ($i < $currentLevel): ?>
                        <a href="index.php?action=level_lesson&level=<?php echo $i; ?>" class="info-icon">i</a>
                    <?php endif; ?>
                    <img src="<?php echo htmlspecialchars($levelData['image'] ?? 'views/images/coming-soon.jpg'); ?>" 
                        alt="Level <?php echo $i; ?>" class="level-image">
                    <div class="status-indicator">
                        <?php echo $i < $currentLevel ? '✓' : ($i === $currentLevel ? '▶' : '🔒'); ?>
                    </div>
                    <div class="level-number">Level <?php echo $i; ?></div>
                    <div class="level-category"><?php echo htmlspecialchars($levelData['Category'] ?? '🔒'); ?></div>
                    <?php if (isset($levelStars[$i])): ?>
                        <div class="level-stars"><?php echo $levelStars[$i]; ?></div>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>
        </div>

        <?php
        $currentLevel = isset($currentLevel) && is_int($currentLevel) && $currentLevel > 0 ? $currentLevel : 1;
        $currentLevelData = isset($levelsData[$currentLevel]) ? $levelsData[$currentLevel] : [
            'image' => 'views/images/coming-soon.jpg',
            'Category' => 'Unknown'
        ];
        ?>

        <div class="current-level-modal" id="current-level-modal">
            <div class="current-level-modal-content">
                <img src="<?php echo htmlspecialchars($currentLevelData['image']); ?>" alt="Current Level">
                <h3>Level <?php echo $currentLevel; ?></h3>
                <p><?php echo htmlspecialchars($currentLevelData['Category']); ?></p>
                <?php if (isset($levelStars[$currentLevel])): ?>
                    <div class="stars"><?php echo $levelStars[$currentLevel]; ?></div>
                <?php endif; ?>
                <button class="play-btn" onclick="window.location.href='index.php?action=level_game&level=<?php echo $currentLevel; ?>'">Play Now</button>
            </div>
        </div>

        <div class="pagination">
            <?php if ($currentPage > 1): ?>
                <a href="index.php?action=level_game&page=<?php echo $currentPage - 1; ?>&manual=1">Previous</a>
            <?php else: ?>
                <a href="#" class="disabled">Previous</a>
            <?php endif; ?>

            <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                <a href="index.php?action=level_game&page=<?php echo $page; ?>&manual=1"
                   class="<?php echo $page === $currentPage ? 'active' : ''; ?>">
                    <?php echo $page; ?>
                </a>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="index.php?action=level_game&page=<?php echo $currentPage + 1; ?>&manual=1">Next</a>
            <?php else: ?>
                <a href="#" class="disabled">Next</a>
            <?php endif; ?>
        </div>

        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function(event) {
            const mechanicsModal = document.getElementById('mechanicsModal');
            const badgesModal = document.getElementById('badgesModal');
            const currentLevelModal = document.getElementById('current-level-modal');
            if (event.target === mechanicsModal) {
                mechanicsModal.style.display = 'none';
            } else if (event.target === badgesModal) {
                badgesModal.style.display = 'none';
            } else if (event.target === currentLevelModal) {
                currentLevelModal.style.display = 'none';
            }
        };

        const currentLevel = <?php echo json_encode($currentLevel); ?>;
        const completedLevels = <?php echo json_encode($completedLevels); ?>;
        const levelGrid = document.getElementById('level-grid');
        const levelsPerPage = 21;
        const currentPage = <?php echo json_encode($currentPage); ?>;
        const totalLevels = <?php echo json_encode($totalLevels); ?>;
        const startLevel = <?php echo json_encode($startLevel); ?>;
        const endLevel = <?php echo json_encode($endLevel); ?>;

        function showCurrentLevelModal() {
            const modal = document.getElementById('current-level-modal');
            if (modal && currentLevel >= startLevel && currentLevel <= endLevel) {
                modal.style.display = 'flex';
            }
        }

        function checkAndUnlockNextLevel() {
            const nextLevel = completedLevels.length + 1;
            if (nextLevel <= totalLevels && !completedLevels.includes(nextLevel - 1)) {
                const nextLevelBox = document.querySelector(`.level-box[data-level="${nextLevel}"]`);
                if (nextLevelBox && nextLevelBox.classList.contains('locked')) {
                    nextLevelBox.classList.remove('locked');
                    nextLevelBox.classList.add('unlocking');
                    setTimeout(() => {
                        nextLevelBox.classList.remove('unlocking');
                        nextLevelBox.classList.add('current');
                        nextLevelBox.querySelector('.status-indicator').textContent = '▶';
                        nextLevelBox.onclick = () => window.location.href = `index.php?action=level_game&level=${nextLevel}`;
                        showCurrentLevelModal();
                    }, 1000);
                    nextLevelBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    showCurrentLevelModal();
                }
            } else {
                showCurrentLevelModal();
            }
        }

        function animateProgressBar() {
            const progressFill = document.getElementById('progress-fill');
            progressFill.style.width = '0%';
            setTimeout(() => {
                progressFill.style.width = '<?php echo ($currentLevel / $totalLevels) * 100; ?>%';
            }, 100);
        }

        window.onload = function() {
            animateProgressBar();
            const urlParams = new URLSearchParams(window.location.search);
            const isManualNavigation = urlParams.get('manual') === '1';
            const correctPage = Math.ceil(currentLevel / levelsPerPage);

            if (!isManualNavigation && currentPage !== correctPage) {
                window.location.href = `index.php?action=level_game&page=${correctPage}`;
            } else {
                checkAndUnlockNextLevel();
                const currentLevelBox = document.querySelector(`.level-box[data-level="${currentLevel}"]`);
                if (currentLevelBox) {
                    currentLevelBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        };
    </script>
</body>
</html>