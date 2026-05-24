<?php
session_start();
require_once 'controllers/GameController.php';
require_once 'controllers/ProfessorController.php';
require_once 'controllers/AdminController.php';

$gameController = new GameController();
$professorController = new ProfessorController();
$adminController = new AdminController();

$action = isset($_GET['action']) ? $_GET['action'] : 'student';

switch ($action) {
    // Professor-related actions
    case 'professor_login':
        $professorController->login();
        break;
    case 'professor_dashboard':
        if (isset($_SESSION['professor_id'])) {
            $professorController->dashboard();
        } else {
            header("Location: index.php?action=professor_login");
        }
        break;
    case 'professor_manage_words':
        if (isset($_SESSION['professor_id'])) {
            $professorController->professorManageWords();
        } else {
            header("Location: index.php?action=professor_login");
        }
        break;
    case 'generate_code':
        if (isset($_SESSION['professor_id'])) {
            $professorController->generateCode();
        } else {
            header("Location: index.php?action=professor_login");
        }
        break;
    case 'professor_create_word':
        if (isset($_SESSION['professor_id'])) {
            $professorController->createWord();
        } else {
            header("Location: index.php?action=professor_login");
        }
        break;
    case 'professor_update_word':
        if (isset($_SESSION['professor_id'])) {
            $professorController->updateWord();
        } else {
            header("Location: index.php?action=professor_login");
        }
        break;
    case 'professor_delete_word':
        if (isset($_SESSION['professor_id'])) {
            $professorController->deleteWord();
        } else {
            header("Location: index.php?action=professor_login");
        }
        break;
    // Student-related actions
    case 'student':
        $gameController->play();
        break;
    case 'student_info':
        $gameController->studentInfo();
        break;
    case 'start_game':
        $gameController->startGame();
        break;
    case 'save_progress':
        $gameController->saveProgress();
        break;
    case 'student_info_level':
        $gameController->studentInfoLevel();
        break;
    case 'level_game':
        $gameController->levelGame();
        break;
    case 'level_lesson':
        $gameController->levelLesson();
        break;
    case 'save_level_progress':
        $gameController->saveLevelProgress();
        break;
    case 'reveal_word':
        $gameController->revealWord();
        break;
    case 'reset_level':
        $gameController->resetLevel();
        break;
    case 'certificate':
        $gameController->certificate();
        break;
    // Admin-related actions
    case 'admin_login':
        $adminController->adminLogin();
        break;
    case 'admin_dashboard':
        $adminController->adminDashboard();
        break;
    case 'create_level':
        $adminController->createLevel();
        break;
    case 'update_level':
        $adminController->updateLevel();
        break;
    case 'delete_level':
        $adminController->deleteLevel();
        break;
    case 'create_category':
        $adminController->createCategory();
        break;
    case 'update_category':
        $adminController->updateCategory();
        break;
    case 'delete_category':
        $adminController->deleteCategory();
        break;
    case 'manage_words':
        $adminController->manageWords();
        break;
    case 'admin_create_word':
        $adminController->createWord();
        break;
    case 'admin_update_word':
        $adminController->updateWord();
        break;
    case 'admin_delete_word':
        $adminController->deleteWord();
        break;
    case 'admin_logout':
        $adminController->adminLogout();
        break;
    default:
        $gameController->play();
}
?>