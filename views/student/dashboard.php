<?php
session_start();
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1d2671, #c33764);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            position: relative;
        }

        /* ===== LOGOUT BUTTON ===== */
        .logout-btn {
            position: absolute;
            top: 25px;
            right: 30px;
            padding: 10px 22px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            color: white;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.25);
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255, 0, 0, 0.35);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.35);
        }

        .student-container {
            width: 100%;
            max-width: 1100px;
            padding: 40px 20px;
            text-align: center;
        }

        .student-container h1 {
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .student-container p.sub {
            opacity: 0.85;
            font-size: 1rem;
        }

        .dashboard-cards {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .dash-card {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            padding: 30px 20px;
            text-decoration: none;
            color: white;
            backdrop-filter: blur(14px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .dash-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                120deg,
                transparent,
                rgba(255,255,255,0.25),
                transparent
            );
            transform: translateX(-100%);
            transition: 0.6s;
        }

        .dash-card:hover::before {
            transform: translateX(100%);
        }

        .dash-card:hover {
            transform: translateY(-8px) scale(1.02);
        }

        .dash-card span.icon {
            font-size: 2.8rem;
            display: block;
            margin-bottom: 15px;
        }

        .dash-card h3 {
            font-size: 1.4rem;
            margin-bottom: 8px;
        }

        .dash-card p {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .dash-card.danger {
            background: rgba(255, 255, 255, 0.15)
}

        .dash-card.danger:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        @media (max-width: 600px) {
            .student-container h1 {
                font-size: 1.8rem;
            }

            .logout-btn {
                top: 15px;
                right: 15px;
                padding: 8px 18px;
                font-size: 0.85rem;
            }
        }
    </style>
</head>

<body>

<!-- Logout Button -->
<a href="logout.php" class="logout-btn">🚪 Logout</a>

<div class="student-container">
    <h1>Welcome, <?= $_SESSION['student_name'] ?> 🎓</h1>
    <p class="sub">Manage your projects & applications</p>

    <div class="dashboard-cards">

        <a href="projects.php" class="dash-card">
            <span class="icon">📂</span>
            <h3>Projects</h3>
            <p>Browse and apply for available projects</p>
        </a>

        <a href="status.php" class="dash-card">
            <span class="icon">📥</span>
            <h3>Application Status</h3>
            <p>Track approvals & rejections</p>
        </a>

        <a href="team.php" class="dash-card danger">
            <span class="icon">📩</span>
            <h3>Project Detais</h3>
            <p>View assigned group and payment details</p>
        </a>

    </div>
</div>

</body>
</html>
