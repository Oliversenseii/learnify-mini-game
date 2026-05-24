<?php
class Professor {
    private $wordsearch_conn;
    private $lms_conn;

    public function __construct($wordsearch_db, $lms_db) {
        $this->wordsearch_conn = $wordsearch_db;
        $this->lms_conn = $lms_db;
    }

    public function login($username, $password) {
        $query = "SELECT * FROM professors WHERE username = :username";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $professor = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($professor && password_verify($password, $professor['password'])) {
            return $professor;
        }
        return false;
    }

    public function generateGameCode($categoryId, $professorId) {
        $code = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);
        $query = "INSERT INTO game_codes (code, category_id, professor_id) VALUES (:code, :category_id, :professor_id)";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':code', $code);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->bindParam(':professor_id', $professorId);
        $stmt->execute();
        return $code;
    }

    public function getGameCodes($professorId) {
        $query = "SELECT gc.id, gc.code, c.name AS category_name, COUNT(sp.id) AS students_played 
                  FROM game_codes gc 
                  JOIN categories c ON gc.category_id = c.id 
                  LEFT JOIN student_progress sp ON sp.game_code_id = gc.id 
                  WHERE gc.professor_id = :professor_id 
                  GROUP BY gc.id";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':professor_id', $professorId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentProgress($professorId, $gameCode = null) {
        $query = "SELECT sp.student_name, sp.student_email, sp.start_time, sp.end_time, 
                  TIMEDIFF(sp.end_time, sp.start_time) AS time_taken 
                  FROM student_progress sp 
                  JOIN game_codes gc ON sp.game_code_id = gc.id 
                  WHERE gc.professor_id = :professor_id";
        if ($gameCode) {
            $query .= " AND gc.code = :game_code";
        }
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':professor_id', $professorId);
        if ($gameCode) {
            $stmt->bindParam(':game_code', $gameCode);
        }
        $stmt->execute();
        $studentProgress = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($studentProgress as &$progress) {
            $stmt = $this->lms_conn->prepare("SELECT image FROM users WHERE email = ? AND userType = 'Student'");
            $stmt->execute([$progress['student_email']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $progress['image_path'] = $user['image'] ?? 'images/default.jpg';
        }

        return $studentProgress;
    }

    public function getStudentLevelProgress() {
        $query = "SELECT slp.student_email, slp.level_id, l.level_number, slp.completed_at 
                  FROM student_level_progress slp 
                  JOIN levels l ON slp.level_id = l.id 
                  WHERE slp.completed_at IS NOT NULL 
                  ORDER BY slp.student_email, l.level_number";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $studentLevelProgress = [];
        foreach ($results as $row) {
            $studentLevelProgress[$row['student_email']][] = [
                'level_number' => $row['level_number'],
                'completed_at' => $row['completed_at']
            ];
        }
        return $studentLevelProgress;
    }

    public function getWordsByProfessor($professorId, $categoryId = null) {
        $query = "SELECT w.id, w.word, c.name AS category_name, c.id AS category_id 
                  FROM words w 
                  JOIN categories c ON w.category_id = c.id 
                  WHERE w.professor_id = :professor_id";
        if ($categoryId) {
            $query .= " AND w.category_id = :category_id";
        }
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':professor_id', $professorId);
        if ($categoryId) {
            $stmt->bindParam(':category_id', $categoryId);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategories() {
        $query = "SELECT id, name FROM categories";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createWord($word, $categoryId, $professorId) {
        $query = "INSERT INTO words (word, category_id, professor_id) VALUES (:word, :category_id, :professor_id)";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':word', $word);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->bindParam(':professor_id', $professorId);
        return $stmt->execute();
    }

    public function updateWord($wordId, $word, $categoryId, $professorId) {
        $query = "UPDATE words SET word = :word, category_id = :category_id 
                  WHERE id = :id AND professor_id = :professor_id";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':word', $word);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->bindParam(':id', $wordId);
        $stmt->bindParam(':professor_id', $professorId);
        return $stmt->execute();
    }

    public function deleteWord($wordId, $professorId) {
        $query = "DELETE FROM words WHERE id = :id AND professor_id = :professor_id";
        $stmt = $this->wordsearch_conn->prepare($query);
        $stmt->bindParam(':id', $wordId);
        $stmt->bindParam(':professor_id', $professorId);
        return $stmt->execute();
    }
}