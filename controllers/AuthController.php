<?php
session_start();

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Hardcoded Admin Credentials
    $admin_user = "admin";
    $admin_pass = "admin123";

    if ($username === $admin_user && $password === $admin_pass) {

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;

        header("Location: ../views/admin/dashboard.php");
        exit();

    }
     else {
        header("Location: ../views/admin/login.php?error=1");
        exit();
    }
}
