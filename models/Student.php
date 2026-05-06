<?php
require_once __DIR__ . '/../config/db.php';

class Student {

    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }
    public function getAll() {
    $sql = "SELECT id, name, department, skills, email FROM students";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
    }

    public function register($name, $department, $skills, $email, $password) {
        $sql = "INSERT INTO students (name, department, skills, email, password)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$name, $department, $skills, $email, $password]);
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM students WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $student = $stmt->fetch();

        if ($student && password_verify($password, $student['password'])) {
            return $student;
        }
        return false;
    }
    public function emailExists($email) {
        $stmt = $this->db->prepare("SELECT id FROM students WHERE email=? LIMIT 1");
        $stmt->execute([$email]);
        return $stmt->fetch() ? true : false;
    }

}
