<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Search Game</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="views/styles.css">
    <style>
        .game-mode-toggle { margin: 10px 0; text-align: center; }
        .game-mode-btn { padding: 8px 15px; margin: 0 5px; cursor: pointer; border: none; border-radius: 5px; background: #ecf0f1; color: #2c3e50; font-size: 14px; font-weight: 500; transition: all 0.3s ease; }
        .game-mode-btn.active { background: #3498db; color: white; }
        .game-mode-btn:hover { background: #dcdcdc; }
        .rotate-btn { padding: 8px 15px; margin: 5px; cursor: pointer; border: none; border-radius: 5px; background: #2ecc71; color: white; font-size: 14px; font-weight: 500; transition: all 0.3s ease; }
        .rotate-btn:hover { background: #27ae60; }
        #word-container { display: none; background: #fff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); padding: 10px; max-height: 70vh; overflow-y: auto; width: 100%; max-width: 800px; user-select: none; font-family: 'Courier New', Courier, monospace; font-weight: bold; }
        .word-grid { display: grid; grid-template-columns: repeat(20, 30px); gap: 4px; margin: 0 auto; width: fit-content; line-height: 1; }
        .word-char { display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; font-size: 20px; text-transform: uppercase; background: transparent; border: none; transition: background 0.3s ease; }
        .word-char.selected { background: #f1c40f; }
        .word-char.found.color-0 { background: #87ceeb; }
        .word-char.found.color-1 { background: #ffa500; }
        .word-char.found.color-2 { background: #90ee90; }
        .word-char.found.color-3 { background: #ff6347; }
        .word-char.found.color-4 { background: #dda0dd; }
        #grid { transition: transform 0.5s ease-in-out; }
        #word-grid { transition: transform 0.5s ease-in-out; }
        .flipping { transform: scaleY(-1); }
        .game-wrapper.fullscreen #word-container { max-height: 80vh; max-width: 1400px; }
        .game-wrapper.fullscreen .word-grid { grid-template-columns: repeat(20, 1fr); }

        /* Completion Screen Styles */
        .completion-screen { 
            display: none; 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0, 0, 0, 0.85); 
            z-index: 1000; 
            justify-content: center; 
            align-items: center; 
            flex-direction: column; 
            color: white; 
            font-family: 'Poppins', sans-serif; 
            text-align: center; 
            animation: fadeIn 0.5s ease-in-out; 
        }
        @keyframes fadeIn { 
            0% { opacity: 0; } 
            100% { opacity: 1; } 
        }
        .completion-screen h2 { 
            font-size: 48px; 
            margin-bottom: 20px; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            background: linear-gradient(135deg, #ffd700, #ff8c00); 
            -webkit-background-clip: text; 
            background-clip: text; 
            color: transparent; 
            animation: glowTitle 2s infinite alternate; 
        }
        @keyframes glowTitle { 
            0% { text-shadow: 0 0 10px rgba(255, 215, 0, 0.5); } 
            100% { text-shadow: 0 0 20px rgba(255, 215, 0, 0.9), 0 0 30px rgba(255, 165, 0, 0.7); } 
        }
        .completion-screen .stars { 
            font-size: 60px; 
            margin-bottom: 30px; 
            display: flex; 
            justify-content: center; 
            gap: 15px; 
            animation: starPop 0.8s ease-out forwards; 
        }
        .completion-screen .stars span { 
            color: #ffd700; 
            animation: starSpin 1.5s infinite; 
        }
        @keyframes starPop { 
            0% { transform: scale(0); opacity: 0; } 
            80% { transform: scale(1.2); opacity: 1; } 
            100% { transform: scale(1); opacity: 1; } 
        }
        @keyframes starSpin { 
            0% { transform: rotate(0deg); } 
            100% { transform: rotate(360deg); } 
        }
        .completion-screen .message-container { 
            position: relative; 
            padding: 20px; 
            background: rgba(255, 255, 255, 0.1); 
            border-radius: 15px; 
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.5); 
            overflow: hidden; 
        }
        .completion-screen .message { 
            font-size: 36px; 
            font-weight: 500; 
            color: #fff; 
            animation: messageSlide 1s ease-out forwards; 
        }
        @keyframes messageSlide { 
            0% { transform: translateY(100%); opacity: 0; } 
            100% { transform: translateY(0); opacity: 1; } 
        }
        .completion-screen .message-container::before { 
            content: ''; 
            position: absolute; 
            top: -50%; 
            left: -50%; 
            width: 200%; 
            height: 200%; 
            background: radial-gradient(circle, rgba(255, 255, 255, 0.4) 0%, transparent 70%); 
            animation: sparkle 3s infinite; 
            pointer-events: none; 
        }
        @keyframes sparkle { 
            0% { transform: rotate(0deg) translateX(-50%); opacity: 0; } 
            50% { opacity: 1; } 
            100% { transform: rotate(360deg) translateX(50%); opacity: 0; } 
        }
        .completion-screen .continue-btn { 
            padding: 12px 30px; 
            font-size: 20px; 
            background: linear-gradient(135deg, #3498db, #6e8efb); 
            color: white; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            transition: transform 0.3s ease, box-shadow 0.3s ease; 
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3); 
            animation: popIn 0.5s ease-out 0.9s forwards; 
        }
        .completion-screen .continue-btn:hover { 
            transform: scale(1.05); 
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4); 
            background: linear-gradient(135deg, #6e8efb, #3498db); 
        }
        .completion-screen .continue-btn:active { 
            transform: scale(0.95); 
        }
        .game-wrapper.fullscreen .completion-screen { 
            width: 100vw; 
            height: 100vh; 
        }
    </style>
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
            <h1>Word Search Challenge</h1>
            <?php if (isset($gameData) && !empty($gameData)): ?>
                <div class="game-mode-toggle">
                    <button class="game-mode-btn active" data-mode="grid">Grid Mode</button>
                    <button class="game-mode-btn" data-mode="words">Words Mode</button>
                </div>
            <?php endif; ?>
        </header>
        <div class="game-container">
            <div class="game-content">
                <?php if (isset($gameData) && !empty($gameData)): ?>
                    <div class="leaderboard-container">
                        <h2>Leaderboard</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Name</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $currentCategory = $gameData[0]['category_name'];
                                $filteredLeaderboard = array_filter($leaderboard, function($entry) use ($currentCategory) {
                                    return $entry['category_name'] === $currentCategory;
                                });
                                $filteredLeaderboard = array_values($filteredLeaderboard);
                                foreach ($filteredLeaderboard as $index => $entry): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo htmlspecialchars($entry['student_name']); ?></td>
                                        <td><?php echo substr($entry['time_taken'], 0, 8); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                <div class="grid-container">
                    <?php if (!isset($gameData) || empty($gameData)): ?>
                        <?php if (isset($error)): ?>
                            <p class="error"><?php echo $error; ?></p>
                        <?php endif; ?>
                        <form method="POST" action="index.php?action=student" class="form-group">
                            <label>Enter Game Code: <input type="text" name="game_code" required></label>
                            <button type="submit" class="btn">Start Game</button>
                        </form>
                        <a href="index.php?action=student_info_level" class="btn">Play Level Mode</a>
                    <?php else: ?>
                        <div class="grid-header">
                            <h2>Category: <?php echo htmlspecialchars($gameData[0]['category_name']); ?></h2>
                            <div class="grid-controls">
                                <div id="timer">Time: 00:00:00</div>
                                <button id="fullscreen-btn" class="btn btn-fullscreen">Full Screen</button>
                            </div>
                        </div>
                        <div id="grid"></div>
                        <div id="word-container">
                            <div class="word-grid" id="word-grid"></div>
                        </div><br>
                        <button id="rotate-btn" class="rotate-btn">Flip</button>
                    <?php endif; ?>
                </div>
                <?php if (isset($gameData) && !empty($gameData)): ?>
                    <div class="word-list-container">
                        <h2>Words to Find</h2>
                        <ul id="word-list">
                            <?php foreach ($gameData as $index => $data): ?>
                                <li data-word="<?php echo htmlspecialchars($data['word']); ?>" data-color-index="<?php echo $index % 5; ?>">
                                    <?php echo htmlspecialchars($data['word']); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>
    <!-- Completion Screen -->
    <div class="completion-screen" id="completion-screen">
        <h2>Game Completed!</h2>
        <div class="stars" id="completion-stars"></div>
        <div class="message-container">
            <div class="message" id="completion-message"></div>
        </div>
        <button class="continue-btn" id="continue-btn">Back to Menu</button>
    </div>
    <audio id="correctSound" src="views/audio/correct-98705.mp3" preload="auto"></audio>
    <?php if (isset($gameData) && !empty($gameData)): ?>
        <script>
            const words = <?php echo json_encode(array_column($gameData, 'word')); ?>;
            const gameCodeId = <?php echo $gameData[0]['game_code_id']; ?>;
            const rows = 10;
            const cols = 20;
            let grid = Array(rows).fill().map(() => Array(cols).fill(''));
            let wordPositions = {};
            let startTime = new Date();
            let timerInterval;
            let isFullscreen = false;
            let foundWords = new Set();
            let isFlipped = false;
            let currentMode = 'grid';
            let selectedCells = [];
            let currentCellSizeGrid = 30;
            let currentCellSizeWords = 30;

            function startTimer() {
                timerInterval = setInterval(() => {
                    const now = new Date();
                    const diff = Math.floor((now - startTime) / 1000);
                    const hours = Math.floor(diff / 3600).toString().padStart(2, '0');
                    const minutes = Math.floor((diff % 3600) / 60).toString().padStart(2, '0');
                    const seconds = (diff % 60).toString().padStart(2, '0');
                    document.getElementById('timer').textContent = `Time: ${hours}:${minutes}:${seconds}`;
                }, 1000);
            }

            function calculateStars(timeTaken) {
                if (timeTaken <= 90) return { stars: '★★★', count: 3 };
                else if (timeTaken <= 180) return { stars: '★★', count: 2 };
                else return { stars: '★', count: 1 };
            }

            function getMessageForStars(stars) {
                switch (stars) {
                    case '★★★': return 'Excellent';
                    case '★★': return 'Great';
                    case '★': return 'Good';
                    default: return 'Completed';
                }
            }

            function generateGrid() {
                const directions = [
                    [0, 1], [0, -1], [1, 0], [-1, 0],
                    [1, 1], [-1, -1], [1, -1], [-1, 1]
                ];
                words.forEach(word => {
                    let placed = false;
                    let attempts = 0;
                    const maxAttempts = 100;
                    while (!placed && attempts < maxAttempts) {
                        const direction = directions[Math.floor(Math.random() * directions.length)];
                        const row = Math.floor(Math.random() * rows);
                        const col = Math.floor(Math.random() * cols);
                        if (canPlaceWord(word, row, col, direction)) {
                            placeWord(word, row, col, direction);
                            placed = true;
                        }
                        attempts++;
                    }
                });
                fillEmptySpaces();
                renderGrid();
                renderWordsMode();
                startTimer();
            }

            function canPlaceWord(word, row, col, [dr, dc]) {
                const len = word.length;
                const endRow = row + (len - 1) * dr;
                const endCol = col + (len - 1) * dc;
                if (endRow < 0 || endRow >= rows || endCol < 0 || endCol >= cols) return false;
                for (let i = 0; i < len; i++) {
                    const r = row + i * dr;
                    const c = col + i * dc;
                    if (grid[r][c] !== '' && grid[r][c] !== word[i]) return false;
                }
                return true;
            }

            function placeWord(word, row, col, [dr, dc]) {
                let positions = [];
                for (let i = 0; i < word.length; i++) {
                    const r = row + i * dr;
                    const c = col + i * dc;
                    grid[r][c] = word[i];
                    positions.push({ row: r, col: c });
                }
                wordPositions[word] = positions;
            }

            function fillEmptySpaces() {
                for (let i = 0; i < rows; i++) {
                    for (let j = 0; j < cols; j++) {
                        if (grid[i][j] === '') {
                            grid[i][j] = String.fromCharCode(65 + Math.floor(Math.random() * 26));
                        }
                    }
                }
            }

            function flipGrid() {
                const gridDiv = document.getElementById('grid');
                const wordGrid = document.getElementById('word-grid');
                gridDiv.classList.add('flipping');
                wordGrid.classList.add('flipping');

                setTimeout(() => {
                    const newGrid = Array(rows).fill().map(() => Array(cols).fill(''));
                    const newWordPositions = {};

                    for (let i = 0; i < rows; i++) {
                        for (let j = 0; j < cols; j++) {
                            newGrid[rows - 1 - i][j] = grid[i][j];
                        }
                    }

                    for (const word in wordPositions) {
                        const positions = wordPositions[word];
                        const newPositions = positions.map(pos => ({
                            row: rows - 1 - pos.row,
                            col: pos.col
                        }));
                        newWordPositions[word] = newPositions;
                    }

                    grid = newGrid;
                    wordPositions = newWordPositions;
                    isFlipped = !isFlipped;
                    renderGrid(currentCellSizeGrid);
                    renderWordsMode(currentCellSizeWords);
                    gridDiv.classList.remove('flipping');
                    wordGrid.classList.remove('flipping');
                }, 250);
            }

            function renderGrid(cellSize = 30) {
                const gridDiv = document.getElementById('grid');
                gridDiv.innerHTML = '';
                gridDiv.style.display = currentMode === 'grid' ? 'grid' : 'none';
                gridDiv.style.gridTemplateColumns = `repeat(${cols}, ${cellSize}px)`;
                for (let i = 0; i < rows; i++) {
                    for (let j = 0; j < cols; j++) {
                        const cell = document.createElement('div');
                        cell.className = 'cell';
                        cell.textContent = grid[i][j];
                        cell.dataset.row = i;
                        cell.dataset.col = j;
                        cell.style.width = `${cellSize}px`;
                        cell.style.height = `${cellSize}px`;
                        cell.style.fontSize = `${cellSize * 0.5}px`;
                        cell.addEventListener('click', selectCell);
                        gridDiv.appendChild(cell);
                    }
                }
                currentCellSizeGrid = cellSize;
                reapplyHighlights();
            }

            function renderWordsMode(cellSize = 30) {
                const wordContainer = document.getElementById('word-container');
                const wordGrid = document.getElementById('word-grid');
                wordContainer.style.display = currentMode === 'words' ? 'block' : 'none';
                wordGrid.innerHTML = '';
                wordGrid.style.gridTemplateColumns = `repeat(${cols}, ${cellSize}px)`;
                for (let i = 0; i < rows; i++) {
                    for (let j = 0; j < cols; j++) {
                        const span = document.createElement('span');
                        span.className = 'word-char';
                        span.textContent = grid[i][j];
                        span.dataset.row = i;
                        span.dataset.col = j;
                        span.style.width = `${cellSize}px`;
                        span.style.height = `${cellSize}px`;
                        span.style.fontSize = `${cellSize * 0.7}px`;
                        wordGrid.appendChild(span);
                    }
                }
                currentCellSizeWords = cellSize;
                wordGrid.addEventListener('mousedown', startLongPress);
                wordGrid.addEventListener('mousemove', continueLongPress);
                wordGrid.addEventListener('mouseup', endLongPress);
                wordGrid.addEventListener('touchstart', startLongPress);
                wordGrid.addEventListener('touchmove', continueLongPress);
                wordGrid.addEventListener('touchend', endLongPress);
                reapplyHighlightsWordsMode();
            }

            function reapplyHighlights() {
                foundWords.forEach(word => {
                    const li = document.querySelector(`#word-list li[data-word="${word}"]`);
                    if (li) {
                        li.classList.add('found');
                        const colorIndex = li.dataset.colorIndex;
                        wordPositions[word].forEach(pos => {
                            const cell = document.querySelector(`#grid [data-row="${pos.row}"][data-col="${pos.col}"]`);
                            if (cell) cell.classList.add('found', `color-${colorIndex}`);
                        });
                    }
                });
            }

            function reapplyHighlightsWordsMode() {
                foundWords.forEach(word => {
                    const li = document.querySelector(`#word-list li[data-word="${word}"]`);
                    if (li) {
                        li.classList.add('found');
                        const colorIndex = li.dataset.colorIndex;
                        wordPositions[word].forEach(pos => {
                            const char = document.querySelector(`.word-char[data-row="${pos.row}"][data-col="${pos.col}"]`);
                            if (char) char.classList.add('found', `color-${colorIndex}`);
                        });
                    }
                });
            }

            function selectCell(event) {
                if (currentMode !== 'grid') return;
                const cell = event.target;
                const pos = { row: +cell.dataset.row, col: +cell.dataset.col };
                const index = selectedCells.findIndex(p => p.row === pos.row && p.col === pos.col);
                if (index !== -1) {
                    selectedCells.splice(index, 1);
                    cell.classList.remove('selected');
                } else {
                    selectedCells.push(pos);
                    cell.classList.add('selected');
                }
                checkWord();
            }

            let isDragging = false;
            function startLongPress(event) {
                if (currentMode !== 'words') return;
                event.preventDefault();
                isDragging = true;
                selectedCells = [];
                const target = event.target.classList.contains('word-char') ? event.target : event.target.closest('.word-char');
                if (target) {
                    const pos = { row: +target.dataset.row, col: +target.dataset.col };
                    selectedCells.push(pos);
                    target.classList.add('selected');
                }
            }

            function continueLongPress(event) {
                if (!isDragging || currentMode !== 'words') return;
                event.preventDefault();
                const target = event.target.classList.contains('word-char') ? event.target : event.target.closest('.word-char');
                if (target && !target.classList.contains('selected')) {
                    const pos = { row: +target.dataset.row, col: +target.dataset.col };
                    selectedCells.push(pos);
                    target.classList.add('selected');
                }
            }

            function endLongPress(event) {
                if (currentMode !== 'words') return;
                isDragging = false;
                checkWord();
                selectedCells.forEach(pos => {
                    const char = document.querySelector(`.word-char[data-row="${pos.row}"][data-col="${pos.col}"]`);
                    if (char) char.classList.remove('selected');
                });
                selectedCells = [];
            }

            function checkWord() {
                if (selectedCells.length < 1) return;
                const selectedString = selectedCells.map(pos => grid[pos.row][pos.col]).join('');
                const reversedString = selectedString.split('').reverse().join('');
                const wordList = document.getElementById('word-list').getElementsByTagName('li');
                for (let li of wordList) {
                    const word = li.dataset.word;
                    if (selectedString.includes(word) || reversedString.includes(word)) {
                        if (!foundWords.has(word)) {
                            foundWords.add(word);
                            const colorIndex = li.dataset.colorIndex;
                            li.classList.add('found');
                            if (currentMode === 'grid') {
                                wordPositions[word].forEach(pos => {
                                    const cell = document.querySelector(`#grid [data-row="${pos.row}"][data-col="${pos.col}"]`);
                                    if (cell) {
                                        cell.classList.add('found', `color-${colorIndex}`);
                                        cell.classList.remove('selected');
                                    }
                                });
                            } else {
                                wordPositions[word].forEach(pos => {
                                    const char = document.querySelector(`.word-char[data-row="${pos.row}"][data-col="${pos.col}"]`);
                                    if (char) {
                                        char.classList.add('found', `color-${colorIndex}`);
                                        char.classList.remove('selected');
                                    }
                                });
                            }
                            document.getElementById('correctSound').play();
                            checkGameCompletion();
                        }
                        selectedCells = [];
                        break;
                    }
                }
            }

            function checkGameCompletion() {
                const wordList = document.getElementById('word-list').getElementsByTagName('li');
                const allFound = Array.from(wordList).every(li => li.classList.contains('found'));
                if (allFound) {
                    clearInterval(timerInterval);
                    const endTime = new Date();
                    const timeTaken = Math.floor((endTime - startTime) / 1000);
                    const starData = calculateStars(timeTaken);
                    const message = getMessageForStars(starData.stars);

                    // Exit fullscreen if active
                    if (isFullscreen) {
                        document.exitFullscreen();
                        isFullscreen = false;
                        document.querySelector('.game-wrapper').classList.remove('fullscreen');
                        document.getElementById('fullscreen-btn').textContent = 'Full Screen';
                        renderGrid(30);
                        renderWordsMode(30);
                    }

                    // Show completion screen
                    const completionScreen = document.getElementById('completion-screen');
                    const completionStars = document.getElementById('completion-stars');
                    const completionMessage = document.getElementById('completion-message');
                    const continueBtn = document.getElementById('continue-btn');

                    completionScreen.style.display = 'flex';
                    completionStars.innerHTML = '';
                    for (let i = 0; i < starData.count; i++) {
                        const star = document.createElement('span');
                        star.textContent = '★';
                        star.style.animationDelay = `${i * 0.2}s`;
                        completionStars.appendChild(star);
                    }
                    completionMessage.textContent = message;

                    saveProgress();

                    continueBtn.onclick = () => {
                        completionScreen.style.display = 'none';
                        window.location.href = 'index.php?action=student_info';
                    };
                }
            }

            function saveProgress() {
                const completedWords = Array.from(document.querySelectorAll('#word-list li.found')).map(li => li.textContent);
                fetch('index.php?action=save_progress', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `game_code_id=${gameCodeId}&completed_words=${JSON.stringify(completedWords)}`
                }).then(response => response.json()).then(data => {
                    if (data.status !== 'success') {
                        console.error('Failed to save progress');
                    }
                });
            }

            document.getElementById('fullscreen-btn').addEventListener('click', toggleFullscreen);
            document.getElementById('rotate-btn').addEventListener('click', flipGrid);
            document.querySelectorAll('.game-mode-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    currentMode = btn.dataset.mode;
                    document.querySelectorAll('.game-mode-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    renderGrid(currentCellSizeGrid);
                    renderWordsMode(currentCellSizeWords);
                });
            });

            function toggleFullscreen() {
                const gameWrapper = document.querySelector('.game-wrapper');
                const completionScreen = document.getElementById('completion-screen');
                if (!isFullscreen) {
                    gameWrapper.requestFullscreen();
                    gameWrapper.classList.add('fullscreen');
                    document.getElementById('fullscreen-btn').textContent = 'Exit Full Screen';
                    adjustGridSize();
                    if (completionScreen.style.display === 'flex') {
                        completionScreen.style.width = '100vw';
                        completionScreen.style.height = '100vh';
                    }
                } else {
                    document.exitFullscreen();
                    gameWrapper.classList.remove('fullscreen');
                    document.getElementById('fullscreen-btn').textContent = 'Full Screen';
                    renderGrid(30);
                    renderWordsMode(30);
                    if (completionScreen.style.display === 'flex') {
                        completionScreen.style.width = '100%';
                        completionScreen.style.height = '100%';
                    }
                }
                isFullscreen = !isFullscreen;
            }

            function adjustGridSize() {
                const viewportHeight = window.innerHeight;
                const viewportWidth = window.innerWidth;
                const gridHeaderHeight = document.querySelector('.grid-header').offsetHeight || 60;
                const wordListWidth = 250;
                const availableHeight = viewportHeight - gridHeaderHeight - 40;
                const availableWidth = viewportWidth - wordListWidth - 60;
                const cellSizeHeight = availableHeight / rows;
                const cellSizeWidth = availableWidth / cols;
                const cellSizeGrid = Math.min(cellSizeHeight, cellSizeWidth, 50);
                const cellSizeWords = Math.min(cellSizeHeight, cellSizeWidth, 40);
                renderGrid(cellSizeGrid);
                renderWordsMode(cellSizeWords);
            }

            document.addEventListener('fullscreenchange', () => {
                const completionScreen = document.getElementById('completion-screen');
                if (!document.fullscreenElement) {
                    document.querySelector('.game-wrapper').classList.remove('fullscreen');
                    document.getElementById('fullscreen-btn').textContent = 'Full Screen';
                    isFullscreen = false;
                    renderGrid(30);
                    renderWordsMode(30);
                    if (completionScreen.style.display === 'flex') {
                        completionScreen.style.width = '100%';
                        completionScreen.style.height = '100%';
                    }
                } else {
                    adjustGridSize();
                    if (completionScreen.style.display === 'flex') {
                        completionScreen.style.width = '100vw';
                        completionScreen.style.height = '100vh';
                    }
                }
            });

            generateGrid();
        </script>
    <?php endif; ?>
</body>
</html>