<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

require_once "../../config/db.php";

$db = (new Database())->connect();
$student_id = $_SESSION['student_id'];

$sql = "SELECT p.title, a.status
        FROM applications a
        JOIN projects p ON a.project_id = p.id
        WHERE a.student_id = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$student_id]);
$applications = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Application Status</title>
    <!-- <link rel="stylesheet" href="../../public/css/style.css"> -->
     <style>
        /* ===== STATUS PAGE ===== */

        /* Page background */
        body {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        /* Header */
        header {
            text-align: center;
            color: #ffffff;
            padding: 40px 20px 25px;
        }

        header h1 {
            font-size: 32px;
            margin-bottom: 6px;
        }

        /* Layout */
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-bottom: 60px;
        }

        /* Card */
        .card {
            width: 100%;
            max-width: 700px;
            background: #ffffff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f3f4f6;
            padding: 12px;
            text-align: left;
            font-weight: 700;
            border-bottom: 2px solid #e5e7eb;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            color: #374151;
        }

        tr:hover {
            background: #f9fafb;
        }

        /* Status styles */
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.approved {
            background: #dcfce7;
            color: #166534;
        }

        .status-badge.rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Button */
        .btn {
            margin-top: 20px;
            padding: 12px 25px;
            background: #262368;
            color: #ffffff;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: 0.3s;
        }

        .btn:hover {
            background: #4338ca;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .card {
                padding: 22px;
            }

            header h1 {
                font-size: 26px;
            }
        }


     </style>
</head>

<body class="auth-body">

<header class="auth-header">
    <h1>My Application Status</h1>
    <p>Track your project applications</p>
</header>

<div class="container">

    <div class="card auth-card status-card">

        <table class="status-table">
            <thead>
                <tr>
                    <th>Project Title</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($applications) > 0): ?>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><?= htmlspecialchars($app['title']) ?></td>
                            <td>
                                <span class="status-badge <?= strtolower($app['status']) ?>">
                                    <?= htmlspecialchars($app['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2" style="text-align:center; padding:20px;">
                            No applications found
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <a href="projects.php" class="btn back-btn">← Back to Projects</a>
    <a href="dashboard.php" class="btn back-btn">← Back to Home</a>

</div>

</body>
</html>
