<?php
session_start();
require_once __DIR__ . '/../models/Student.php';

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $studentModel = new Student();
    $student = $studentModel->login($email, $password);

    if ($student) {
        
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['name'];

        // ✅ Redirect to dashboard 
        header("Location: ../views/student/dashboard.php");
        exit();

    } else {
        header("Location: ../views/student/login.php?error=1");
        exit();
    }
}
