<?php
class AdminModel {
    private $wordsearch_db;
    private $lms_db;

    public function __construct($wordsearch_db, $lms_db) {
        $this->wordsearch_db = $wordsearch_db;
        $this->lms_db = $lms_db;
    }

    // Level CRUD
    public function getAllLevels() {
        $stmt = $this->wordsearch_db->prepare("SELECT * FROM levels ORDER BY id");
        $stmt->execute();
        $levels = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($levels as &$level) {
            $level['words'] = json_decode($level['words'], true) ?? [];
        }
        return $levels;
    }

    public function getLevelById($levelId) {
        $stmt = $this->wordsearch_db->prepare("SELECT * FROM levels WHERE id = ?");
        $stmt->execute([$levelId]);
        $level = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($level) {
            $level['words'] = json_decode($level['words'], true) ?? [];
        }
        return $level;
    }

    public function createLevel($levelNumber, $category, $words, $imagePath) {
        $wordsJson = json_encode($words);
        $stmt = $this->wordsearch_db->prepare("INSERT INTO levels (level_number, Category, words, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$levelNumber, $category, $wordsJson, $imagePath]);
    }

    public function updateLevel($levelId, $levelNumber, $category, $words, $imagePath) {
        $wordsJson = json_encode($words);
        $stmt = $this->wordsearch_db->prepare("UPDATE levels SET level_number = ?, Category = ?, words = ?, image = ? WHERE id = ?");
        $stmt->execute([$levelNumber, $category, $wordsJson, $imagePath, $levelId]);
    }

    public function deleteLevel($levelId) {
        $stmt = $this->wordsearch_db->prepare("DELETE FROM levels WHERE id = ?");
        $stmt->execute([$levelId]);
    }

    // Category CRUD
    public function getAllCategories() {
        $stmt = $this->wordsearch_db->prepare("SELECT * FROM categories ORDER BY id");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoryById($categoryId) {
        $stmt = $this->wordsearch_db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$categoryId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createCategory($name, $strand) {
        $stmt = $this->wordsearch_db->prepare("INSERT INTO categories (name, strand) VALUES (?, ?)");
        $stmt->execute([$name, $strand]);
    }

    public function updateCategory($categoryId, $name, $strand) {
        $stmt = $this->wordsearch_db->prepare("UPDATE categories SET name = ?, strand = ? WHERE id = ?");
        $stmt->execute([$name, $strand, $categoryId]);
    }

    public function deleteCategory($categoryId) {
        $stmt = $this->wordsearch_db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$categoryId]);
    }

    // Word CRUD
    public function getWordsByCategory($categoryId) {
        $stmt = $this->wordsearch_db->prepare("SELECT * FROM words WHERE category_id = ? ORDER BY id");
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getWordById($wordId) {
        $stmt = $this->wordsearch_db->prepare("SELECT * FROM words WHERE id = ?");
        $stmt->execute([$wordId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createWord($categoryId, $word) {
        $stmt = $this->wordsearch_db->prepare("INSERT INTO words (category_id, word) VALUES (?, ?)");
        $stmt->execute([$categoryId, $word]);
    }

    public function updateWord($wordId, $word) {
        $stmt = $this->wordsearch_db->prepare("UPDATE words SET word = ? WHERE id = ?");
        $stmt->execute([$word, $wordId]);
    }

    public function deleteWord($wordId) {
        $stmt = $this->wordsearch_db->prepare("DELETE FROM words WHERE id = ?");
        $stmt->execute([$wordId]);
    }
}