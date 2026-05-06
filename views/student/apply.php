<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['project_id'])) {
    header("Location: projects.php");
    exit();
}

$project_id = (int) $_GET['project_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply Project</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>

<header>
    <h1>Apply for Project</h1>
</header>

<div class="container">
    <div class="card">
        <h2>Confirm Application</h2>

        <form method="POST" action="../../controllers/StudentController.php">
            <input type="hidden" name="project_id" value="<?= $project_id ?>">

            <p>
                Are you sure you want to apply for this project?
            </p>

            <button class="btn" name="apply">Confirm Apply</button>
            <a href="projects.php" class="btn" style="background:#ccc;color:#000;">
                Cancel
            </a>
        </form>
    </div>
</div>

</body>
</html>
