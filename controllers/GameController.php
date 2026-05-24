<?php
require_once 'models/Database.php';
require_once 'models/Game.php';

class GameController {
    private $gameModel;
    private $lms_db;

    public function __construct() {
        $db = new Database();
        $this->gameModel = new Game($db->getWordsearchConnection(), $db->getLMSConnection());
        $this->lms_db = $db->getLMSConnection();
    }

    public function play() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['game_code'])) {
            $gameCode = $_POST['game_code'];
            $gameData = $this->gameModel->getGameData($gameCode);
            if ($gameData && !empty($gameData)) {
                $_SESSION['game_code'] = $gameCode;
                $_SESSION['game_code_id'] = $gameData[0]['game_code_id'];
                $_SESSION['category_name'] = $gameData[0]['category_name'];
                header("Location: index.php?action=student_info");
                exit;
            } else {
                $error = "Invalid game code!";
                $leaderboard = $this->gameModel->getLeaderboard();
                require_once 'views/student_game.php';
            }
        } else {
            $leaderboard = $this->gameModel->getLeaderboard();
            require_once 'views/student_game.php';
        }
    }

    public function studentInfo() {
        if (!isset($_SESSION['game_code'])) {
            header("Location: index.php?action=student");
            exit;
        }

        $game_code_id = $_SESSION['game_code_id'];
        $game_code = $_SESSION['game_code'];
        $category_name = $_SESSION['category_name'];

        $leaderboard = $this->gameModel->getLeaderboard($category_name);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentName = $_POST['student_name'];
            $studentEmail = $_POST['student_email'];
            $password = $_POST['password'];

            $stmt = $this->gameModel->getWordsearchConnection()->prepare(
                "SELECT * FROM student_progress WHERE student_email = ? AND game_code_id = ?"
            );
            $stmt->execute([$studentEmail, $game_code_id]);
            $existingProgress = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($existingProgress) {
                $error = "You have already played this game with this email!";
                require_once 'views/student_info.php';
                exit;
            }

            $stmt = $this->lms_db->prepare("SELECT * FROM users WHERE email = ? AND userType = 'Student'");
            $stmt->execute([$studentEmail]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($password, $user['password'])) {
                $error = "Invalid email or password.";
                require_once 'views/student_info.php';
                exit;
            }

            $_SESSION['student_name'] = $studentName;
            $_SESSION['student_email'] = $studentEmail;
            header("Location: index.php?action=start_game");
            exit;
        } else {
            require_once 'views/student_info.php';
        }
    }

    public function startGame() {
        if (!isset($_SESSION['game_code']) || !isset($_SESSION['student_name']) || !isset($_SESSION['student_email'])) {
            header("Location: index.php?action=student");
            exit;
        }

        $studentName = $_SESSION['student_name'];
        $studentEmail = $_SESSION['student_email'];
        $gameCode = $_SESSION['game_code'];
        $gameData = $this->gameModel->getGameData($gameCode);

        if ($gameData && !empty($gameData)) {
            $startTime = date('Y-m-d H:i:s');
            $_SESSION['start_time'] = $startTime;
            $leaderboard = $this->gameModel->getLeaderboard($gameData[0]['category_name']);
            require_once 'views/student_game.php';
        } else {
            $error = "Invalid game code!";
            $leaderboard = $this->gameModel->getLeaderboard();
            require_once 'views/student_game.php';
        }
    }

    public function saveProgress() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentName = $_SESSION['student_name'];
            $studentEmail = $_SESSION['student_email'];
            $gameCodeId = $_POST['game_code_id'];
            $completedWords = json_encode($_POST['completed_words']);
            $startTime = $_SESSION['start_time'];
            $endTime = date('Y-m-d H:i:s');
            $this->gameModel->saveProgress($studentName, $studentEmail, $gameCodeId, $completedWords, $startTime, $endTime);
            echo json_encode(['status' => 'success']);
        }
    }

    public function studentInfoLevel() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentName = $_POST['student_name'];
            $studentEmail = $_POST['student_email'];
            $password = $_POST['password'];

            $stmt = $this->lms_db->prepare("SELECT * FROM users WHERE email = ? AND userType = 'Student'");
            $stmt->execute([$studentEmail]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($password, $user['password'])) {
                $error = "Invalid email or password.";
                require_once 'views/student_info_level.php';
                exit;
            }

            $_SESSION['student_name'] = $studentName;
            $_SESSION['student_email'] = $studentEmail;

            $currentLevel = $this->getCurrentLevel($studentEmail);
            $levelsPerPage = 21;
            $currentPage = ceil($currentLevel / $levelsPerPage);
            header("Location: index.php?action=level_game&page=$currentPage");
            exit;
        } else {
            require_once 'views/student_info_level.php';
        }
    }

    public function levelGame() {
        if (!isset($_SESSION['student_email'])) {
            header("Location: index.php?action=student_info_level");
            exit;
        }
        $studentEmail = $_SESSION['student_email'];
        $currentLevel = $this->getCurrentLevel($studentEmail);

        if ($currentLevel === null || $currentLevel < 1) {
            error_log("Current level is invalid for email: $studentEmail. Defaulting to 1.");
            $currentLevel = 1;
        }

        $completedLevels = $this->gameModel->getStudentLevelProgress($studentEmail);
        $totalLevels = 210;

        if ($currentLevel > $totalLevels && $this->gameModel->checkAllLevelsCompleted($studentEmail)) {
            header("Location: index.php?action=certificate");
            exit;
        }

        $coinBalance = $this->gameModel->getCoinBalance($studentEmail);

        $levelsData = [];
        for ($i = 1; $i <= $totalLevels; $i++) {
            $levelData = $this->gameModel->getLevelData($i);
            if ($levelData) {
                $levelsData[$i] = $levelData;
            } else {
                $levelsData[$i] = [
                    'image' => 'views/images/coming-soon.jpg',
                    'category' => 'Unknown',
                    'lesson' => 'No lesson available'
                ];
            }
        }

        $levelProgress = $this->gameModel->getStudentLevelProgressWithTime($studentEmail);
        $levelStars = [];
        foreach ($levelProgress as $progress) {
            $timeTaken = $progress['time_taken'];
            $stars = $this->calculateStars($timeTaken);
            $levelStars[$progress['level_id']] = $stars;
        }

        $levelsPerBadge = 21;
        $completedLevelsCount = count($completedLevels);
        $currentBadgeIndex = floor($completedLevelsCount / $levelsPerBadge);
        $badges = ['🔰', '⚜️', '💠', '🔥', '💎', '💎ᴠɪᴘ', '🎖️', '⚔️', '🥇', '👑'];
        $currentBadge = isset($badges[$currentBadgeIndex]) ? $badges[$currentBadgeIndex] : null;

        if (isset($_GET['level']) && in_array($_GET['level'], range(1, $totalLevels))) {
            $levelData = $this->gameModel->getLevelData($_GET['level']);
            if (!$levelData) {
                $levelData = [
                    'id' => $_GET['level'],
                    'level_number' => $_GET['level'],
                    'image' => 'views/images/coming-soon.jpg',
                    'category' => 'Unknown',
                    'words' => [],
                    'lesson' => 'No lesson available'
                ];
            }
            $revealedWords = $this->gameModel->getRevealedWords($studentEmail, $levelData['id']);
            $_SESSION['level_start_time'] = time();
            require_once 'views/level_game.php';
        } else {
            $levelsPerPage = 21;
            $totalPages = ceil($totalLevels / $levelsPerPage);
            $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : ceil($currentLevel / $levelsPerPage);
            $currentPage = min($currentPage, $totalPages);
            $startLevel = ($currentPage - 1) * $levelsPerPage + 1;
            $endLevel = min($startLevel + $levelsPerPage - 1, $totalLevels);

            require_once 'views/level_map.php';
        }
    }

    public function levelLesson() {
        if (!isset($_SESSION['student_email']) || !isset($_GET['level'])) {
            header("Location: index.php?action=level_game");
            exit;
        }
    
        $studentEmail = $_SESSION['student_email'];
        $levelId = (int)$_GET['level'];
        $currentLevel = $this->getCurrentLevel($studentEmail);
        $totalLevels = 210;
    
        if ($levelId > $totalLevels) {
            header("Location: index.php?action=level_game");
            exit;
        }
    
        $levelData = $this->gameModel->getLevelData($levelId);
        if (!$levelData) {
            $levelData = [
                'level_number' => $levelId,
                'category' => 'Unknown',
                'image' => 'views/images/coming-soon.jpg',
                'lesson' => 'No lesson available',
                'words' => []
            ];
        }
    
        require_once 'views/level_lesson.php';
    }

    public function saveLevelProgress() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentEmail = $_SESSION['student_email'];
            $levelId = $_POST['level_id'];
            $timeTaken = isset($_POST['time_taken']) ? (int)$_POST['time_taken'] : 0;
            $startTime = $_SESSION['level_start_time'];
            $endTime = time();

            if ($timeTaken <= 0) {
                $timeTaken = $endTime - $startTime;
            }

            $this->gameModel->saveLevelProgress($studentEmail, $levelId, $timeTaken);

            $stars = $this->calculateStars($timeTaken);
            $message = $this->getMessageForStars($stars);
            $coinBalance = $this->gameModel->getCoinBalance($studentEmail);

            $nextLevel = $this->getCurrentLevel($studentEmail);
            if ($nextLevel > 210 && $this->gameModel->checkAllLevelsCompleted($studentEmail)) {
                echo json_encode([
                    'status' => 'completed',
                    'redirect' => 'index.php?action=certificate',
                    'stars' => $stars,
                    'message' => $message,
                    'coins' => $coinBalance
                ]);
            } else {
                $levelsPerPage = 21;
                $nextPage = ceil($nextLevel / $levelsPerPage);
                echo json_encode([
                    'status' => 'success',
                    'redirect' => "index.php?action=level_game&page=$nextPage",
                    'stars' => $stars,
                    'message' => $message,
                    'coins' => $coinBalance
                ]);
            }
        }
    }

    public function revealWord() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentEmail = $_SESSION['student_email'];
            $levelId = $_POST['level_id'];
            $word = $_POST['word'];
            $coinCost = 50;

            $success = $this->gameModel->spendCoins($studentEmail, $levelId, $word, $coinCost);
            if ($success) {
                $coinBalance = $this->gameModel->getCoinBalance($studentEmail);
                echo json_encode(['status' => 'success', 'coins' => $coinBalance, 'revealed_word' => $word]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Not enough coins']);
            }
        }
    }

    public function resetLevel() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentEmail = $_SESSION['student_email'];
            $levelId = $_POST['level_id'];

            $success = $this->gameModel->resetLevelProgress($studentEmail, $levelId);
            if ($success) {
                $levelsPerPage = 21;
                $currentPage = ceil($levelId / $levelsPerPage);
                echo json_encode(['status' => 'success', 'redirect' => "index.php?action=level_game&page=$currentPage"]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to reset level']);
            }
        }
    }

    public function certificate() {
        if (!isset($_SESSION['student_email']) || !isset($_SESSION['student_name'])) {
            header("Location: index.php?action=student_info_level");
            exit;
        }
        $studentEmail = $_SESSION['student_email'];
        $studentName = $_SESSION['student_name'];
        if ($this->gameModel->checkAllLevelsCompleted($studentEmail)) {
            require_once 'views/certificate.php';
        } else {
            header("Location: index.php?action=level_game");
            exit;
        }
    }

    private function getCurrentLevel($studentEmail) {
        try {
            if (empty($studentEmail)) {
                error_log("Student email is empty in getCurrentLevel.");
                return 1;
            }
            $query = "SELECT MAX(level_id) as last_level FROM student_level_progress 
                      WHERE student_email = :student_email AND completed_at IS NOT NULL";
            $stmt = $this->gameModel->getWordsearchConnection()->prepare($query);
            $stmt->bindParam(':student_email', $studentEmail);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $lastLevel = $result['last_level'] ? (int)$result['last_level'] : 0;
            return $lastLevel + 1;
        } catch (Exception $e) {
            error_log("Error in getCurrentLevel for email $studentEmail: " . $e->getMessage());
            return 1;
        }
    }

    private function calculateStars($timeTaken) {
        if ($timeTaken <= 90) return '★★★';
        elseif ($timeTaken <= 180) return '★★';
        else return '★';
    }

    private function getMessageForStars($stars) {
        switch ($stars) {
            case '★★★': return 'Excellent';
            case '★★': return 'Great';
            case '★': return 'Good';
            default: return 'Completed';
        }
    }
}
?>