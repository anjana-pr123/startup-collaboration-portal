<?php
session_start();

require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../models/Team.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Payment.php';

/* ======================
    STUDENT REGISTRATION
====================== */
if (isset($_POST['register'])) {

    $name       = trim($_POST['name']);
    $department = trim($_POST['department']);
    $skills     = trim($_POST['skills']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];

    if (!$name || !$department || !$skills || !$email || !$password) {
        header("Location: ../views/student/register.php?error=empty");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../views/student/register.php?error=email");
        exit();
    }

    if (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[@$!%*?&]/', $password)
    ) {
        header("Location: ../views/student/register.php?error=password");
        exit();
    }

    $student = new Student();

    if ($student->emailExists($email)) {
        header("Location: ../views/student/register.php?error=exists");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $student->register($name, $department, $skills, $email, $hashedPassword);

    header("Location: ../views/student/login.php?success=1");
    exit();
}
/* ======================
   PROJECT APPLICATION
====================== */
if (isset($_POST['apply'])) {

    if (!isset($_SESSION['student_id'])) {
        header("Location: ../views/student/login.php");
        exit();
    }

    $student_id = (int)$_SESSION['student_id'];
    $project_id = (int)($_POST['project_id'] ?? 0);

    if ($project_id <= 0) {
        header("Location: ../views/student/projects.php?error=badproject");
        exit();
    }

    $projectModel = new Project();
    $project = $projectModel->getById($project_id);

    if (!$project) {
        header("Location: ../views/student/projects.php?error=notfound");
        exit();
    }

    /* ❌ BLOCK if deadline passed */
    if (strtotime($project['deadline']) < time()) {
        header("Location: ../views/student/projects.php?error=deadline");
        exit();
    }

    /* ❌ BLOCK if project already assigned */
    if ($project['status'] !== 'Open') {
        header("Location: ../views/student/projects.php?error=assigned");
        exit();
    }

    $appModel = new Application();

    /* ❌ Block if student already has approved active project */
    if ($appModel->hasActiveApprovedProject($student_id)) {
        header("Location: ../views/student/projects.php?blocked=1");
        exit();
    }

    /* ❌ Block duplicate apply */
    if ($appModel->alreadyApplied($student_id, $project_id)) {
        header("Location: ../views/student/projects.php?already_applied=1");
        exit();
    }

    /* ✅ Apply */
    $appModel->apply($student_id, $project_id);

    header("Location: ../views/student/status.php?applied=1");
    exit();
}

/* ======================
   LEADER: UPDATE STATUS
   ✅ LOCK when payment is Approved
====================== */
if (isset($_POST['update_project_status'])) {
    if (!isset($_SESSION['student_id'])) {
        header("Location: ../views/student/login.php");
        exit();
    }

    $student_id = (int)$_SESSION['student_id'];
    $status     = $_POST['status'] ?? '';
    $project_id = (int)($_POST['project_id'] ?? 0);

    if ($project_id <= 0) {
        header("Location: ../views/student/team.php?error=badproject");
        exit();
    }

    if (!in_array($status, ['In Progress', 'Completed'], true)) {
        header("Location: ../views/student/team.php?error=badstatus");
        exit();
    }

    $teamModel = new Team();

    if (!$teamModel->isLeader($project_id, $student_id)) {
        header("Location: ../views/student/team.php?error=notleader");
        exit();
    }

    // ✅ LOCK CHECK (payment approved)
    $paymentModel = new Payment();
    $payment = $paymentModel->getByProject($project_id);
    if (($payment['status'] ?? '') === 'Approved') {
        header("Location: ../views/student/team.php?error=locked");
        exit();
    }

    $projectModel = new Project();
    $projectModel->updateStatus($project_id, $status);

    header("Location: ../views/student/team.php?success=status");
    exit();
}

/* ======================
   LEADER: REQUEST PAYMENT
   ✅ No amount input
   ✅ Amount = project budget
   ✅ LOCK when payment is Approved
====================== */
if (isset($_POST['request_payment'])) {
    if (!isset($_SESSION['student_id'])) {
        header("Location: ../views/student/login.php");
        exit();
    }

    $student_id = (int)$_SESSION['student_id'];
    $project_id = (int)($_POST['project_id'] ?? 0);

    if ($project_id <= 0) {
        header("Location: ../views/student/team.php?error=badproject");
        exit();
    }

    $teamModel = new Team();

    if (!$teamModel->isLeader($project_id, $student_id)) {
        header("Location: ../views/student/team.php?error=notleader");
        exit();
    }

    // ✅ LOCK CHECK (payment approved)
    $paymentModel = new Payment();
    $payment = $paymentModel->getByProject($project_id);
    if (($payment['status'] ?? '') === 'Approved') {
        header("Location: ../views/student/team.php?error=locked");
        exit();
    }

    $projectModel = new Project();
    $project = $projectModel->getById($project_id);

    if (!$project || ($project['status'] ?? '') !== 'Completed') {
        header("Location: ../views/student/team.php?error=notcompleted");
        exit();
    }

    // ✅ Auto amount from project budget
    $amount = (float)($project['budget'] ?? 0);
    if ($amount <= 0) {
        header("Location: ../views/student/team.php?error=nobudget");
        exit();
    }

    $ok = $paymentModel->requestPayment($project_id, $student_id, $amount);

    header("Location: ../views/student/team.php?" . ($ok ? "success=payment" : "error=paymentexists"));
    exit();
}
