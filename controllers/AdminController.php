<?php
require_once 'models/Database.php';
require_once 'models/AdminModel.php';

class AdminController {
    private $adminModel;
    private $lms_db;

    public function __construct() {
        $db = new Database();
        $this->adminModel = new AdminModel($db->getWordsearchConnection(), $db->getLMSConnection());
        $this->lms_db = $db->getLMSConnection();
    }

    public function adminLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $stmt = $this->lms_db->prepare("SELECT * FROM users WHERE email = ? AND userType = 'Admin'");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_email'] = $email;
                header("Location: index.php?action=admin_dashboard");
                exit;
            } else {
                $error = "Invalid email or password.";
                require_once 'views/admin/admin_login.php';
            }
        } else {
            require_once 'views/admin/admin_login.php';
        }
    }

    public function adminDashboard() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        $levels = $this->adminModel->getAllLevels();
        $categories = $this->adminModel->getAllCategories();
        require_once 'views/admin/admin_dashboard.php';
    }

    public function createLevel() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $levelNumber = $_POST['level_number'];
            $category = $_POST['Category'];
            $words = explode(',', $_POST['words']);
            $words = array_map('trim', $words);

            // Handle image upload
            $imagePath = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $imageExt = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = 'level_' . $levelNumber . '_' . time() . '.' . $imageExt;
                $imagePath = $uploadDir . $imageName;
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                    $_SESSION['error_message'] = "Failed to upload image.";
                    header("Location: index.php?action=create_level");
                    exit;
                }
            }

            $this->adminModel->createLevel($levelNumber, $category, $words, $imagePath);
            $_SESSION['success_message'] = "Level created successfully!";
            header("Location: index.php?action=admin_dashboard");
            exit;
        } else {
            require_once 'views/admin/create_level.php';
        }
    }

    public function updateLevel() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        $levelId = $_GET['id'];
        $level = $this->adminModel->getLevelById($levelId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $levelNumber = $_POST['level_number'];
            $category = $_POST['Category'];
            $words = explode(',', $_POST['words']);
            $words = array_map('trim', $words);

            // Handle image upload
            $imagePath = $level['image']; // Keep existing image if no new upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $imageExt = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = 'level_' . $levelNumber . '_' . time() . '.' . $imageExt;
                $imagePath = $uploadDir . $imageName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                    // Delete old image if it exists and is different
                    if ($level['image'] && file_exists($level['image']) && $level['image'] !== $imagePath) {
                        unlink($level['image']);
                    }
                } else {
                    $_SESSION['error_message'] = "Failed to upload image.";
                    header("Location: index.php?action=update_level&id=$levelId");
                    exit;
                }
            }

            $this->adminModel->updateLevel($levelId, $levelNumber, $category, $words, $imagePath);
            $_SESSION['success_message'] = "Level updated successfully!";
            header("Location: index.php?action=admin_dashboard");
            exit;
        } else {
            require_once 'views/admin/update_level.php';
        }
    }

    public function deleteLevel() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        $levelId = $_GET['id'];
        $level = $this->adminModel->getLevelById($levelId);
        if ($level['image'] && file_exists($level['image'])) {
            unlink($level['image']); // Delete associated image
        }
        $this->adminModel->deleteLevel($levelId);
        $_SESSION['success_message'] = "Level deleted successfully!";
        header("Location: index.php?action=admin_dashboard");
        exit;
    }

    public function createCategory() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $strand = $_POST['strand'];
            $this->adminModel->createCategory($name, $strand);
            $_SESSION['success_message'] = "Category created successfully!";
            header("Location: index.php?action=admin_dashboard");
            exit;
        } else {
            require_once 'views/admin/create_category.php';
        }
    }

    public function updateCategory() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        $categoryId = $_GET['id'];
        $category = $this->adminModel->getCategoryById($categoryId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $strand = $_POST['strand'];
            $this->adminModel->updateCategory($categoryId, $name, $strand);
            $_SESSION['success_message'] = "Category updated successfully!";
            header("Location: index.php?action=admin_dashboard");
            exit;
        } else {
            require_once 'views/admin/update_category.php';
        }
    }

    public function deleteCategory() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        $categoryId = $_GET['id'];
        $this->adminModel->deleteCategory($categoryId);
        $_SESSION['success_message'] = "Category deleted successfully!";
        header("Location: index.php?action=admin_dashboard");
        exit;
    }

    public function manageWords() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        $categoryId = $_GET['category_id'];
        $words = $this->adminModel->getWordsByCategory($categoryId);
        $category = $this->adminModel->getCategoryById($categoryId);
        require_once 'views/admin/manage_words.php';
    }

    public function createWord() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        $categoryId = $_GET['category_id'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $word = $_POST['word'];
            $this->adminModel->createWord($categoryId, $word);
            $_SESSION['success_message'] = "Word created successfully!";
            header("Location: index.php?action=manage_words&category_id=$categoryId");
            exit;
        } else {
            require_once 'views/admin/create_word.php';
        }
    }

    public function updateWord() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        $wordId = $_GET['id'];
        $word = $this->adminModel->getWordById($wordId);
        $categoryId = $word['category_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newWord = $_POST['word'];
            $this->adminModel->updateWord($wordId, $newWord);
            $_SESSION['success_message'] = "Word updated successfully!";
            header("Location: index.php?action=manage_words&category_id=$categoryId");
            exit;
        } else {
            require_once 'views/admin/update_word.php';
        }
    }

    public function deleteWord() {
        if (!isset($_SESSION['admin_email'])) {
            header("Location: index.php?action=admin_login");
            exit;
        }

        $wordId = $_GET['id'];
        $word = $this->adminModel->getWordById($wordId);
        $categoryId = $word['category_id'];
        $this->adminModel->deleteWord($wordId);
        $_SESSION['success_message'] = "Word deleted successfully!";
        header("Location: index.php?action=manage_words&category_id=$categoryId");
        exit;
    }

    public function adminLogout() {
        unset($_SESSION['admin_email']);
        header("Location: index.php?action=admin_login");
        exit;
    }
}