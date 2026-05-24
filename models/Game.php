<?php
class Game {
    private $wordsearch_conn;
    private $lms_conn;

    public function __construct($wordsearch_db, $lms_db) {
        $this->wordsearch_conn = $wordsearch_db;
        $this->lms_conn = $lms_db;
    }

    public function getWordsearchConnection() {
        return $this->wordsearch_conn;
    }

    public function getGameData($gameCode) {
        $query = "SELECT gc.id AS game_code_id, c.name AS category_name, w.word 
                  FROM game_codes gc 
                  JOIN categories c ON gc.category_id = c.id 
                  JOIN words w ON w.category_id = c.id AND w.professor_id = gc.professor_id 
                  WHERE gc.code = :code";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':code', $gameCode);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result ?: [];
    }

    public function saveProgress($studentName, $studentEmail, $gameCodeId, $completedWords, $startTime, $endTime) {
        $completedWordsJson = json_encode($completedWords);
        $query = "INSERT INTO student_progress (student_name, student_email, game_code_id, completed_words, start_time, end_time) 
                  VALUES (:student_name, :student_email, :game_code_id, :completed_words, :start_time, :end_time)
                  ON DUPLICATE KEY UPDATE completed_words = :completed_words, end_time = :end_time";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':student_name', $studentName);
        $stmt->bindParam(':student_email', $studentEmail);
        $stmt->bindParam(':game_code_id', $gameCodeId);
        $stmt->bindParam(':completed_words', $completedWordsJson);
        $stmt->bindParam(':start_time', $startTime);
        $stmt->bindParam(':end_time', $endTime);
        $stmt->execute();
    }

    public function getLeaderboard($category_name = null) {
        $query = "SELECT sp.student_name, c.name AS category_name, 
                  TIMEDIFF(sp.end_time, sp.start_time) AS time_taken 
                  FROM student_progress sp 
                  JOIN game_codes gc ON sp.game_code_id = gc.id 
                  JOIN categories c ON gc.category_id = c.id 
                  WHERE sp.end_time IS NOT NULL";
        if ($category_name) {
            $query .= " AND c.name = :category_name";
        }
        $query .= " ORDER BY time_taken ASC LIMIT 10";
        $stmt = $this->wordsearch_conn->prepare($query);
        if ($category_name) {
            $stmt->bindParam(':category_name', $category_name);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLevelData($levelNumber) {
        $query = "SELECT id, level_number, Category, words, image, lesson 
                  FROM levels 
                  WHERE level_number = :level_number";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':level_number', $levelNumber);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            $result['words'] = json_decode($result['words'], true);
        }
        return $result ?: [];
    }

    public function saveLevelProgress($studentEmail, $levelId, $timeTaken) {
        $coinsEarned = $this->calculateCoins($timeTaken);
        $query = "INSERT INTO student_level_progress (student_email, level_id, completed_at, time_taken, coins) 
                  VALUES (:student_email, :level_id, NOW(), :time_taken, :coins_earned)
                  ON DUPLICATE KEY UPDATE completed_at = NOW(), time_taken = :time_taken, coins = coins + :coins_earned";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':student_email', $studentEmail);
        $stmt->bindParam(':level_id', $levelId);
        $stmt->bindParam(':time_taken', $timeTaken);
        $stmt->bindParam(':coins_earned', $coinsEarned, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function resetLevelProgress($studentEmail, $levelId) {
        $query = "UPDATE student_level_progress 
                  SET completed_at = NULL, time_taken = NULL, revealed_words = '[]'
                  WHERE student_email = :student_email AND level_id = :level_id";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':student_email', $studentEmail);
        $stmt->bindParam(':level_id', $levelId);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function checkAllLevelsCompleted($studentEmail) {
        $query = "SELECT COUNT(*) as completed FROM student_level_progress 
                  WHERE student_email = :student_email AND completed_at IS NOT NULL";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':student_email', $studentEmail);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['completed'] >= 63;
    }

    public function getStudentLevelProgress($studentEmail) {
        $query = "SELECT level_id FROM student_level_progress 
                  WHERE student_email = :student_email AND completed_at IS NOT NULL";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':student_email', $studentEmail);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getStudentLevelProgressWithTime($studentEmail) {
        $query = "SELECT level_id, time_taken FROM student_level_progress 
                  WHERE student_email = :student_email AND completed_at IS NOT NULL";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':student_email', $studentEmail);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCoinBalance($studentEmail) {
        $query = "SELECT COALESCE(SUM(coins), 0) as total_coins 
                  FROM student_level_progress 
                  WHERE student_email = :student_email";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':student_email', $studentEmail);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total_coins'];
    }

    public function spendCoins($studentEmail, $levelId, $word, $coinCost) {
        $currentCoins = $this->getCoinBalance($studentEmail);
        if ($currentCoins < $coinCost) {
            return false;
        }

        // Deduct coins from the latest level with coins
        $query = "UPDATE student_level_progress 
                  SET coins = GREATEST(coins - :coin_cost, 0)
                  WHERE student_email = :student_email AND coins > 0
                  ORDER BY completed_at DESC LIMIT 1";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':student_email', $studentEmail);
        $stmt->bindParam(':coin_cost', $coinCost, PDO::PARAM_INT);
        $stmt->execute();

        // Record the revealed word for the current level
        $query = "INSERT INTO student_level_progress (student_email, level_id, revealed_words) 
                  VALUES (:student_email, :level_id, JSON_ARRAY(:word))
                  ON DUPLICATE KEY UPDATE revealed_words = JSON_ARRAY_APPEND(
                      COALESCE(revealed_words, '[]'), '$', :word
                  )";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':student_email', $studentEmail);
        $stmt->bindParam(':level_id', $levelId);
        $stmt->bindParam(':word', $word);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function getRevealedWords($studentEmail, $levelId) {
        $query = "SELECT COALESCE(revealed_words, '[]') as revealed_words 
                  FROM student_level_progress 
                  WHERE student_email = :student_email AND level_id = :level_id";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':student_email', $studentEmail);
        $stmt->bindParam(':level_id', $levelId);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result === false) {
            return [];
        }
        return json_decode($result['revealed_words'], true) ?: [];
    }

    private function calculateCoins($timeTaken) {
        if ($timeTaken <= 90) return 10;
        elseif ($timeTaken <= 180) return 5;
        else return 3;
    }
}