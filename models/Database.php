<?php
class Database {
    private $host = 'localhost';
    private $wordsearch_db_name = 'wordsearch_db';
    private $lms_db_name = 'db_lms';
    private $username = 'root'; 
    private $password = '';     
    private $wordsearch_conn;
    private $lms_conn;

    public function getWordsearchConnection() {
        $this->wordsearch_conn = null;
        try {
            $this->wordsearch_conn = new PDO("mysql:host=$this->host;dbname=$this->wordsearch_db_name", $this->username, $this->password);
            $this->wordsearch_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Wordsearch DB Connection error: " . $e->getMessage();
        }
        return $this->wordsearch_conn;
    }

    public function getLMSConnection() {
        $this->lms_conn = null;
        try {
            $this->lms_conn = new PDO("mysql:host=$this->host;dbname=$this->lms_db_name", $this->username, $this->password);
            $this->lms_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "LMS DB Connection error: " . $e->getMessage();
        }
        return $this->lms_conn;
    }
}