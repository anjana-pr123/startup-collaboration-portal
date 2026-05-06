<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

require_once "../../models/Project.php";
require_once "../../models/Application.php";

$projectModel = new Project();
$appModel = new Application();

$projects = $projectModel->getAll();
$student_id = (int)$_SESSION['student_id'];

// ✅ Block only if approved + project not completed
$alreadyApproved = $appModel->hasActiveApprovedProject($student_id);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Projects</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #667eea, #623f86);
            color: white;
        }

        header {
            padding: 20px 40px;
            background: rgba(0,0,0,0.25);
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(10px);
        }

        header h1 { margin: 0; }

        header a {
            color: #ffd369;
            text-decoration: none;
            font-weight: 500;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            padding: 0 20px;
        }

        .card {
            background: rgba(255,255,255,0.15);
            padding: 25px;
            border-radius: 18px;
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.25);
            transition: 0.3s;
        }

        .card:hover { transform: translateY(-8px); }

        .card h2 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .card p {
            margin: 6px 0;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 18px;
            border-radius: 25px;
            background: #00d4ff;
            color: black;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn:hover { background: #00b4d8; }

        .btn.disabled {
            background: rgba(255,255,255,0.4);
            color: #333;
            cursor: not-allowed;
            opacity: 0.8;
        }
    </style>
</head>

<body>

<header>
    <a href="dashboard.php" style="font-size:14px; color:#ffd369; text-decoration:none;">
        ← Return to Home
    </a>

    <p>
        Welcome, <?= htmlspecialchars($_SESSION['student_name']) ?> |
        <a href="status.php">My Applications</a>
    </p>
</header>

<center><h1>Available Projects</h1></center>

<div class="container">
<?php foreach ($projects as $p): ?>
    <div class="card">
        <h2><?= htmlspecialchars($p['title']) ?></h2>
        <p><b>Client:</b> <?= htmlspecialchars($p['client_name']) ?></p>
        <p><b>Skills:</b> <?= htmlspecialchars($p['skills']) ?></p>
        <p><b>Budget:</b> ₹<?= htmlspecialchars($p['budget']) ?></p>
        <p><b>Deadline:</b> <?= htmlspecialchars($p['deadline']) ?></p>
        <p><b>Status:</b> <?= htmlspecialchars($p['status']) ?></p>

     <?php
$deadlinePassed = strtotime($p['deadline']) < time();
$isAssigned = $appModel->projectAlreadyAssigned($p['id']);
$alreadyApplied = $appModel->alreadyApplied($student_id, $p['id']);
?>

<?php if ($alreadyApproved): ?>
    <button class="btn disabled" disabled>Already Assigned</button>

<?php elseif ($deadlinePassed): ?>
    <button class="btn disabled" disabled>Deadline Passed</button>

<?php elseif ($isAssigned): ?>
    <button class="btn disabled" disabled>Team Already Assigned</button>

<?php elseif ($alreadyApplied): ?>
    <button class="btn disabled" disabled>Applied</button>

<?php else: ?>
    <form method="POST" action="../../controllers/StudentController.php" style="display:inline;">
        <input type="hidden" name="project_id" value="<?= (int)$p['id'] ?>">
        <button type="submit" name="apply" class="btn">Apply</button>
    </form>
<?php endif; ?>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>