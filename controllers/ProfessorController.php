<?php
require_once 'models/Database.php';
require_once 'models/Professor.php';

class ProfessorController {
    private $professorModel;

    public function __construct() {
        $db = new Database();
        $this->professorModel = new Professor($db->getWordsearchConnection(), $db->getLMSConnection());
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $professor = $this->professorModel->login($username, $password);
            if ($professor) {
                $_SESSION['professor_id'] = $professor['id'];
                header("Location: index.php?action=professor_dashboard");
            } else {
                $error = "Invalid credentials!";
                require_once 'views/login.php';
            }
        } else {
            require_once 'views/login.php';
        }
    }

    public function dashboard() {
        $gameCodes = $this->professorModel->getGameCodes($_SESSION['professor_id']);
        $selectedCode = isset($_GET['game_code']) ? $_GET['game_code'] : null;
        $studentProgress = $this->professorModel->getStudentProgress($_SESSION['professor_id'], $selectedCode);
        $studentLevelProgress = $this->professorModel->getStudentLevelProgress();
        $categories = $this->professorModel->getCategories();
        require_once 'views/professor_dashboard.php';
    }

    public function professorManageWords() {
        $categories = $this->professorModel->getCategories();
        $categoryFilter = isset($_GET['category_filter']) ? $_GET['category_filter'] : null;
        $words = $this->professorModel->getWordsByProfessor($_SESSION['professor_id'], $categoryFilter);
        require_once 'views/manage_words.php';
    }

    public function generateCode() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryId = $_POST['category_id'];
            $this->professorModel->generateGameCode($categoryId, $_SESSION['professor_id']);
            header("Location: index.php?action=professor_dashboard");
        }
    }

    public function createWord() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $word = $_POST['word'];
            $categoryId = $_POST['category_id'];
            $this->professorModel->createWord($word, $categoryId, $_SESSION['professor_id']);
            header("Location: index.php?action=professor_manage_words" . (isset($_GET['category_filter']) ? "&category_filter=" . $_GET['category_filter'] : ""));
        }
    }

    public function updateWord() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $wordId = $_POST['word_id'];
            $word = $_POST['word'];
            $categoryId = $_POST['category_id'];
            $this->professorModel->updateWord($wordId, $word, $categoryId, $_SESSION['professor_id']);
            $redirect = "index.php?action=professor_manage_words&updated=true"; // Added updated=true
            if (isset($_POST['category_filter']) && !empty($_POST['category_filter'])) {
                $redirect .= "&category_filter=" . $_POST['category_filter'];
            } elseif (isset($_GET['category_filter']) && !empty($_GET['category_filter'])) {
                $redirect .= "&category_filter=" . $_GET['category_filter'];
            }
            header("Location: $redirect");
        }
    }

    public function deleteWord() {
        if (isset($_GET['word_id'])) {
            $wordId = $_GET['word_id'];
            $this->professorModel->deleteWord($wordId, $_SESSION['professor_id']);
            header("Location: index.php?action=professor_manage_words" . (isset($_GET['category_filter']) ? "&category_filter=" . $_GET['category_filter'] : ""));
        }
    }
}