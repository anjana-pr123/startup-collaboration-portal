<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once "../../models/Project.php";
require_once "../../models/Student.php";
require_once "../../models/Application.php";
require_once "../../models/ClientRequest.php";
require_once "../../models/Payment.php";
require_once "../../models/Team.php";




$projectModel = new Project();
$studentModel = new Student();
$appModel = new Application();
$crModel = new ClientRequest();
$paymentModel = new Payment();
$teamModel = new Team();

$projects = $projectModel->getAll();
$students = $studentModel->getAll();
$applications = $appModel->getAll();
$clientRequests = $crModel->getAll();
$payments = $paymentModel->getAllWithDetails();
$teamsSummary = $teamModel->getTeamsSummary();
// ----------------------------
// Pending counts for sidebar badges
// ----------------------------
$pendingApplications = 0;
foreach ($applications as $a) {
    if (($a['status'] ?? '') === 'Pending') $pendingApplications++;
}

$pendingClientRequests = 0;
foreach ($clientRequests as $r) {
    if (($r['status'] ?? '') === 'Pending') $pendingClientRequests++;
}

$pendingPayments = 0;
foreach ($payments as $p) {
    if (($p['status'] ?? '') === 'Pending') $pendingPayments++;
}
?>
<?php
require_once "../../models/Team.php";
$teamModel = new Team();

$teamProjects = [];
foreach ($projects as $p) {
    if ($teamModel->teamExists($p['id'])) {
        $teamProjects[] = (int)$p['id'];
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <!-- <link rel="stylesheet" href="../../public/css/style.css"> -->
    <style>
        /* ===== PREMIUM ADMIN UI ===== */
        /* Sidebar badge */
        .sidebar a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .nav-badge {
            min-width: 22px;
            height: 22px;
            padding: 0 8px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #ef4444, #b91c1c);
            box-shadow: 0 8px 18px rgba(239, 68, 68, 0.35);
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
            background: linear-gradient(135deg, #020617, #0f172a, #1e293b);
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            padding: 25px;
            box-shadow: 5px 0 20px rgba(0, 0, 0, 0.4);
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 35px;
            font-size: 22px;
            color: #38bdf8;
        }

        .sidebar a {
            display: block;
            padding: 14px;
            margin-bottom: 14px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            transform: translateX(8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
        }

        /* Main */
        .main-content {
            flex: 1;
            padding: 40px;
            color: white;
        }

        /* Dashboard Cards */
        .stats {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .stat-card {
            width: 230px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transform: rotate(45deg);
            transition: 0.6s;
        }

        .stat-card:hover::before {
            top: 100%;
            left: 100%;
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.7);
        }

        .stat-card h3 {
            font-size: 16px;
            margin-bottom: 10px;
            color: #c7d2fe;
        }

        .stat-card p {
            font-size: 36px;
            font-weight: bold;
            background: linear-gradient(135deg, #38bdf8, #a78bfa);
            background-clip: text;
            /* standard */
            -webkit-background-clip: text;
            /* Chrome/Safari */
            -webkit-text-fill-color: transparent;
        }

        /* Tables */
        /* ===== MODERN TABLE STYLES ===== */
        .glass-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .glass-table th,
        .glass-table td {
            padding: 15px 20px;
            text-align: left;
            color: white;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        .glass-table th {
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .glass-table tr:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: scale(1.01);
            transition: 0.3s ease;
        }

        .glass-table tr:last-child td {
            border-bottom: none;
        }

        .table-btn {
            padding: 6px 12px;
            border-radius: 8px;
            border: none;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .table-btn.approve {
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }

        .table-btn.reject {
            background: linear-gradient(135deg, #ef4444, #b91c1c);
        }

        .table-btn:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
        }


        /* Forms */
        form input,
        form textarea {
            background: rgba(255, 255, 255, 0.12);
            color: white;
        }

        form input::placeholder,
        form textarea::placeholder {
            color: #cbd5f5;
        }

        /* ===== GLASSMORPHIC FORM ===== */
        .glass-form {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 20px;
            max-width: 600px;
            margin: 0 auto 50px auto;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            color: white;
        }

        .glass-form label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
            color: #c7d2fe;
        }

        .glass-form input,
        .glass-form textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.12);
            color: white;
        }

        .glass-form input::placeholder,
        .glass-form textarea::placeholder {
            color: #cbd5f5;
        }

        .glass-form input:focus,
        .glass-form textarea:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.18);
        }

        .glass-form .btn {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            color: white;
            font-size: 16px;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .glass-form .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        }

        /* ============================
   ADMIN DASHBOARD TABLE VIEW
   (NOT DB-LIKE)
============================ */

        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
            /* row gaps */
        }

        /* Header */
        .admin-table th {
            text-align: left;
            padding: 14px 18px;
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #c7d2fe;
            background: transparent;
            border-bottom: none;
        }

        /* Rows as cards */
        .admin-table tr {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            transition: 0.3s ease;
        }

        .admin-table tr:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.14);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        }

        /* Cells */
        .admin-table td {
            padding: 16px 18px;
            font-size: 15px;
            color: #f8fafc;
        }

        /* Rounded row edges */
        .admin-table tr td:first-child {
            border-top-left-radius: 14px;
            border-bottom-left-radius: 14px;
        }

        .admin-table tr td:last-child {
            border-top-right-radius: 14px;
            border-bottom-right-radius: 14px;
        }

        /* ============================
   STATUS BADGES (ADMIN)
============================ */

        .admin-status {
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .admin-status.pending {
            background: rgba(251, 191, 36, 0.15);
            color: #fde68a;
        }

        .admin-status.approved {
            background: rgba(34, 197, 94, 0.15);
            color: #86efac;
        }

        .admin-status.rejected {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
        }

        /* ============================
   ACTION BUTTON GROUP
============================ */

        .action-group {
            display: flex;
            gap: 10px;
        }

        .action-group .btn {
            padding: 6px 14px;
            font-size: 13px;
            border-radius: 8px;
        }

        /* ============ CREATE GROUP UI (LEVEL 6) ============ */

        .group-hint {
            margin: 12px 0 18px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #c7d2fe;
            font-size: 14px;
            line-height: 1.4;
        }

        .group-hint b {
            color: #fff;
        }

        .group-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-top: 12px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .group-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.14);
            font-weight: 600;
            color: #e2e8f0;
        }

        .group-pill span {
            display: inline-flex;
            min-width: 26px;
            height: 26px;
            border-radius: 999px;
            align-items: center;
            justify-content: center;
            background: rgba(56, 189, 248, 0.18);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #7dd3fc;
            font-weight: 800;
        }

        .group-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .small-btn {
            padding: 10px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            cursor: pointer;
            font-weight: 700;
            transition: .25s;
        }

        .small-btn:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.12);
        }

        .student-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
            margin-top: 14px;
        }

        .student-card {
            padding: 14px 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            transition: .25s;
        }

        .student-card:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
        }

        .student-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .student-name {
            font-weight: 800;
            color: #f8fafc;
            font-size: 15px;
        }

        .role-badge {
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
        }

        .role-badge.leader {
            background: rgba(167, 139, 250, 0.18);
            border-color: rgba(167, 139, 250, 0.35);
            color: #ddd6fe;
        }

        .student-controls {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .control {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            cursor: pointer;
            user-select: none;
            transition: .2s;
        }

        .control:hover {
            background: rgba(255, 255, 255, 0.10);
        }

        .control input {
            width: 16px;
            height: 16px;
        }

        .empty-box {
            margin-top: 14px;
            padding: 16px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px dashed rgba(255, 255, 255, 0.25);
            color: #c7d2fe;
        }

        .limit-warn {
            margin-top: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #fecaca;
            display: none;
        }

        .group-submit-disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        /* =====================================
   GLOBAL APPROVE / REJECT STYLING
   (NO HTML CHANGES REQUIRED)
===================================== */

        /* APPROVE buttons */
        a.btn[href*="approve"] {
            background: linear-gradient(135deg, #22c55e, #16a34a) !important;
            color: #ffffff !important;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(34, 197, 94, 0.35);
            transition: 0.25s ease;
        }

        /* REJECT buttons */
        a.btn[href*="reject"] {
            background: linear-gradient(135deg, #ef4444, #b91c1c) !important;
            color: #ffffff !important;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(239, 68, 68, 0.35);
            transition: 0.25s ease;
        }

        /* Hover animation */
        a.btn[href*="approve"]:hover,
        a.btn[href*="reject"]:hover {
            transform: translateY(-2px);
        }

        .approve-btn {
            background: #22c55e;
            color: white;
        }

        .reject-btn {
            background: #ef4444;
            color: white;
        }

        .approved-btn {
            background: #3b82f6;
            color: white;
        }

        .rejected-btn {
            background: #800000;
            color: white;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            margin-right: 5px;
        }

        /* Disabled state (optional) */
        a.btn[disabled],
        a.btn.disabled {
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
        }

        .admin-status.open {
            background: rgba(56, 189, 248, 0.15);
            color: #7dd3fc;
        }

        .admin-status.inprogress {
            background: rgba(251, 191, 36, 0.15);
            color: #fde68a;
        }

        .admin-status.completed {
            background: rgba(34, 197, 94, 0.15);
            color: #86efac;
        }

        .notify-btn {
            background: #1e88e5;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
        }

        .notify-btn:hover {
            background: #1565c0;
        }
    </style>

</head>

<body>

    <div class="admin-container">

        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <a href="#" onclick="showTab('dashboard')">📊 Dashboard</a>
            <a href="#" onclick="showTab('addProject')">➕ Add Project</a>
            <a href="#" onclick="showTab('students')">👨‍🎓 Students</a>
            <a href="#" onclick="showTab('applications')">
                📥 Applications
                <?php if ($pendingApplications > 0): ?>
                    <span class="nav-badge"><?= $pendingApplications ?></span>
                <?php endif; ?>
            </a>
            <a href="#" onclick="showTab('createGroup')">👥 Create Group</a>
            <a href="#" onclick="showTab('clientRequests')">
                🤝 Client Requests
                <?php if ($pendingClientRequests > 0): ?>
                    <span class="nav-badge"><?= $pendingClientRequests ?></span>
                <?php endif; ?>
            </a>
            <a href="#" onclick="showTab('teams')">👥 Teams</a>
            <a href="#" onclick="showTab('payments')">
                💳 Payments
                <?php if ($pendingPayments > 0): ?>
                    <span class="nav-badge"><?= $pendingPayments ?></span>
                <?php endif; ?>
            </a>
            <a href="logout.php">🚪 Logout</a>

        </div>

        <!-- Main Content -->
        <div class="main-content">

            <!-- Dashboard Tab -->
            <div id="dashboard" class="tab">
                <h1>Dashboard Overview</h1>

                <div class="stats">
                    <div class="stat-card">
                        <h3>Total Projects</h3>
                        <p><?= count($projects) ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Total Students</h3>
                        <p><?= count($students) ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Total Applications</h3>
                        <p><?= count($applications) ?></p>
                    </div>
                </div>
            </div>

            <!-- Add Project Tab -->
            <div id="addProject" class="tab" style="display:none;">
                <h2 style="color:white; text-align:center; margin-bottom:30px;">Add New Project</h2>
                <form action="../../controllers/AdminController.php" method="POST" class="glass-form">
                    <label>Client Name</label>
                    <input type="text" name="client_name" placeholder="Enter client name" required>

                    <label>Project Title</label>
                    <input type="text" name="title" placeholder="Enter project title" required>

                    <label>Project Description</label>
                    <textarea name="description" placeholder="Enter project description" rows="4" required></textarea>

                    <label>Required Skills</label>
                    <input type="text" name="skills" placeholder="e.g., PHP, JS, MySQL" required>

                    <label>Budget</label>
                    <input type="number" name="budget" placeholder="Enter budget" required>

                    <label>Deadline</label>
                    <input type="date" name="deadline" required>

                    <button type="submit" name="add_project" class="btn">Add Project</button>
                </form>
            </div>

            <div id="createGroup" class="tab" style="display:none;">
                <h1>Create Project Group</h1>

                <div class="group-hint">
                    ✅ Select students and choose <b>one leader</b>.
                    If exactly <b>4</b> Approved applications exist, you can create the team immediately.
                </div>

                <form method="POST" action="../../controllers/AdminController.php" class="glass-form" id="groupForm">
                    <label>Select Project:</label>
                    <select name="project_id" id="projectSelect" required>
                        <option value="">-- Select Project --</option>
                        <?php foreach ($projects as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= $p['title'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <div class="group-toolbar">
                        <div class="group-pill">
                            Selected <span id="selectedCount">0</span>
                        </div>

                        <div class="group-actions">
                            <button type="button" class="small-btn" id="selectTop4Btn">Select</button>
                            <button type="button" class="small-btn" id="clearSelectionBtn">Clear</button>
                        </div>
                    </div>

                    <div id="limitWarn" class="limit-warn">
                        ❌ Maximum 4 students only. Unselect someone to continue.
                    </div>
                    <div id="teamMessage"></div>

                    <div id="studentsContainer" class="student-grid">
                        <div class="empty-box">Select a project to view pending applications.</div>
                    </div>

                    <button type="submit" name="assign_group" class="btn" id="assignBtn">Assign Group</button>
                </form>
            </div>



            
            <!-- Students Tab -->
            <div id="students" class="tab" style="display:none;">
                <h1>Registered Students</h1>

                <!-- Search Bar -->
                <form method="GET" action="?tab=students" style="margin-bottom:20px; display:flex; gap:10px; align-items:center;">

                    <input type="hidden" name="tab" value="students">

                    <input type="text"
                        name="search_student"
                        value="<?= $_GET['search_student'] ?? '' ?>"
                        placeholder="🔎 Search name, department, skills, email"
                        style="
                    padding:10px 14px;
                    border-radius:10px;
                    border:none;
                    width:280px;
                    background: rgba(255,255,255,0.12);
                    color:white;
               ">

                    <button class="btn">Search</button>

                </form>

                <?php
                $search = $_GET['search_student'] ?? '';
                $search = strtolower($search);
                ?>

                <table class="admin-table">
                    <tr>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Skills</th>
                        <th>Email</th>
                    </tr>

                    <?php foreach ($students as $s): ?>

                        <?php
                        if ($search != "") {
                            if (
                                strpos(strtolower($s['name']), $search) === false &&
                                strpos(strtolower($s['department']), $search) === false &&
                                strpos(strtolower($s['skills']), $search) === false &&
                                strpos(strtolower($s['email']), $search) === false
                            ) {
                                continue;
                            }
                        }
                        ?>

                        <tr>
                            <td><?= $s['name'] ?></td>
                            <td><?= $s['department'] ?></td>
                            <td><?= $s['skills'] ?></td>
                            <td><?= $s['email'] ?></td>
                        </tr>

                    <?php endforeach; ?>

                </table>

            </div>
            <div id="clientRequests" class="tab" style="display:none;">
                <h1>Client Requests</h1>

                <table class="admin-table">
                    <tr>
                        <th>Project</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Skills</th>
                        <th>Budget</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                    <?php foreach ($clientRequests as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['client_name']) ?></td>
                            <td><?= htmlspecialchars($r['email']) ?></td>
                            <td><?= htmlspecialchars($r['phone']) ?></td>
                            <td><?= htmlspecialchars($r['skills']) ?></td>
                            <td>₹<?= htmlspecialchars($r['budget']) ?></td>
                            <td><?= htmlspecialchars($r['deadline']) ?></td>

                            <td>
                                <span class="admin-status <?= strtolower($r['status']) ?>">
                                    <?= htmlspecialchars($r['status']) ?>
                                </span>
                            </td>

                            <td>
                                <?php if ($r['status'] === 'Pending'): ?>
                                    <div class="action-group">
                                        <a class="btn" href="../../controllers/AdminController.php?approve_request=<?= $r['id'] ?>">Approve</a>
                                        <a class="btn" href="../../controllers/AdminController.php?reject_request=<?= $r['id'] ?>">Reject</a>
                                    </div>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <div id="payments" class="tab" style="display:none;">
                <h1>Payment Requests</h1>

                <table class="admin-table">
                    <tr>
                        <th>Project</th>
                        <th>Leader</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Requested At</th>
                        <th>Action</th>
                    </tr>

                    <?php foreach ($payments as $pay): ?>
                        <tr>
                            <td><?= htmlspecialchars($pay['project_title']) ?></td>
                            <td>
                                <?= htmlspecialchars($pay['leader_name']) ?>
                                <div style="font-size:12px; opacity:.8;"><?= htmlspecialchars($pay['leader_email']) ?></div>
                            </td>
                            <td>₹<?= htmlspecialchars($pay['amount']) ?></td>

                            <td>
                                <span class="admin-status <?= strtolower($pay['status']) ?>">
                                    <?= htmlspecialchars($pay['status']) ?>
                                </span>
                            </td>

                            <td><?= htmlspecialchars($pay['requested_at']) ?></td>

                            <td>
                                <?php if ($pay['status'] === 'Pending'): ?>
                                    <div class="action-group">
                                        <a class="btn" href="../../controllers/AdminController.php?approve_payment=<?= (int)$pay['id'] ?>">Approve</a>
                                        <a class="btn" href="../../controllers/AdminController.php?reject_payment=<?= (int)$pay['id'] ?>">Reject</a>
                                    </div>

                                <?php elseif ($pay['status'] === 'Approved'): ?>
                                    <div class="action-group">
                                        <a class="btn notify-btn"
                                            href="../../controllers/AdminController.php?notify_students_payment=<?= (int)$pay['id'] ?>">
                                            📧 Notify Students
                                        </a>
                                    </div>

                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <div id="teams" class="tab" style="display:none;">
                <h1>Teams / Groups</h1>

                <?php if (empty($teamsSummary)): ?>
                    <div class="empty-box">No teams created yet.</div>
                <?php else: ?>
                    <table class="admin-table">
                        <tr>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Leader</th>
                            <th>Members</th>
                            <th>Team Size</th>
                        </tr>

                        <?php foreach ($teamsSummary as $t): ?>
                            <?php
                            $members = $teamModel->getMembersByProject((int)$t['project_id']);
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($t['project_title']) ?></td>

                                <td>
                                    <span class="admin-status <?= strtolower(str_replace(' ', '', $t['project_status'])) ?>">
                                        <?= htmlspecialchars($t['project_status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($t['leader_name'] ?? '—') ?>
                                    <?php if (!empty($t['leader_email'])): ?>
                                        <div style="font-size:12px; opacity:.8;">
                                            <?= htmlspecialchars($t['leader_email']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php foreach ($members as $m): ?>
                                        <div style="margin-bottom:6px;">
                                            <?= htmlspecialchars($m['name']) ?>
                                            <?= $m['is_leader'] ? " <b>(Leader ⭐)</b>" : "" ?>
                                            <div style="font-size:12px; opacity:.75;">
                                                <?= htmlspecialchars($m['department']) ?> • <?= htmlspecialchars($m['email']) ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </td>

                                <td><b><?= (int)$t['total_members'] ?></b> / 8</td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Applications Tab -->
            <div id="applications" class="tab" style="display:none;">
                <h1>Project Applications</h1>

                <table class="admin-table">
                    <tr>
                        <th>Student</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($applications as $a): ?>
                        <tr>
                            <td><?= $a['student_name'] ?? 'Unknown' ?></td>
                            <td><?= $a['project_title'] ?? 'Unknown' ?></td>
                            <td><?= $a['status'] ?></td>
                            <td>

                                <?php if ($a['status'] === 'Approved'): ?>

                                    <a class="btn approved-btn" href="#">Approved</a>
                                    <a class="btn reject-btn" href="../../controllers/AdminController.php?reject=<?= $a['id'] ?>">Reject</a>

                                <?php elseif ($a['status'] === 'Rejected'): ?>

                                    <a class="btn approve-btn" href="../../controllers/AdminController.php?approve=<?= $a['id'] ?>">Approve</a>
                                    <a class="btn rejected-btn" href="#">Rejected</a>

                                <?php else: ?>

                                    <a class="btn approve-btn" href="../../controllers/AdminController.php?approve=<?= $a['id'] ?>">Approve</a>
                                    <a class="btn reject-btn" href="../../controllers/AdminController.php?reject=<?= $a['id'] ?>">Reject</a>

                                <?php endif; ?>

                            </td>

                        </tr>
                    <?php endforeach; ?>
                </table>

            </div>

        </div>
    </div>


    <script>
        // ---------------------------
        // Tabs
        // ---------------------------
        function showTab(tabId) {
            document.querySelectorAll('.tab').forEach(tab => (tab.style.display = "none"));
            document.getElementById(tabId).style.display = "block";
        }

        const urlParams = new URLSearchParams(window.location.search);
        const tab = urlParams.get("tab") || "dashboard";
        showTab(tab);
    </script>

    <script>
        // ---------------------------
        // Create Group Script (MAX 8)
        // ---------------------------

        const MAX_MEMBERS = 8;

        const applications = <?= json_encode($applications) ?>;
        const teamProjects = <?= json_encode($teamProjects ?? []) ?>;

        const projectSelect = document.getElementById("projectSelect");
        const studentsContainer = document.getElementById("studentsContainer");
        const selectedCountEl = document.getElementById("selectedCount");
        const limitWarn = document.getElementById("limitWarn");
        const clearSelectionBtn = document.getElementById("clearSelectionBtn");
        const selectTopBtn = document.getElementById("selectTop4Btn"); // keep id same to avoid HTML changes
        const assignBtn = document.getElementById("assignBtn");
        const teamMessage = document.getElementById("teamMessage");
        const groupForm = document.getElementById("groupForm");

        function setAssignDisabled(disabled) {
            if (!assignBtn) return;
            assignBtn.disabled = disabled;
            assignBtn.classList.toggle("group-submit-disabled", disabled);
        }

        function updateSelectedCount() {
            const selected = document.querySelectorAll('input[name="students[]"]:checked').length;

            if (selectedCountEl) selectedCountEl.textContent = selected;

            if (selected > MAX_MEMBERS) {
                if (limitWarn) limitWarn.style.display = "block";
                setAssignDisabled(true);
            } else {
                if (limitWarn) limitWarn.style.display = "none";
                setAssignDisabled(false);
            }
        }

        function resetLeaderBadges() {
            document.querySelectorAll(".role-badge").forEach(badge => {
                badge.textContent = "Member";
                badge.classList.remove("leader");
            });
        }

        function setLeaderBadge(studentId) {
            const badge = document.getElementById(`badge-${studentId}`);
            if (badge) {
                badge.textContent = "Leader";
                badge.classList.add("leader");
            }
        }

        function renderStudents(filtered) {
            studentsContainer.innerHTML = "";

            if (!filtered.length) {
                studentsContainer.innerHTML = `<div class="empty-box">No approved students for this project yet.</div>`;
                updateSelectedCount();
                return;
            }

            filtered.forEach(a => {
                const card = document.createElement("div");
                card.className = "student-card";

                card.innerHTML = `
        <div class="student-top">
          <div class="student-name">${a.student_name}</div>
          <div class="role-badge" id="badge-${a.student_id}">Member</div>
        </div>

        <div class="student-controls">
          <label class="control">
            <input type="checkbox" name="students[]" value="${a.student_id}" class="member-check">
            Select
          </label>

          <label class="control">
            <input type="radio" name="leader_id" value="${a.student_id}" class="leader-radio">
            Leader ⭐
          </label>
        </div>
      `;

                studentsContainer.appendChild(card);
            });

            // ✅ checkbox limit events (UPDATED TO 8)
            document.querySelectorAll(".member-check").forEach(cb => {
                cb.addEventListener("change", () => {
                    const checked = document.querySelectorAll(".member-check:checked").length;

                    if (checked > MAX_MEMBERS) {
                        cb.checked = false;
                        if (limitWarn) limitWarn.style.display = "block";
                    }

                    updateSelectedCount();
                });
            });

            // leader badge highlight
            document.querySelectorAll(".leader-radio").forEach(radio => {
                radio.addEventListener("change", () => {
                    resetLeaderBadges();
                    setLeaderBadge(radio.value);
                });
            });

            updateSelectedCount();
        }

        // Project selection change
        if (projectSelect) {
            projectSelect.addEventListener("change", () => {
                const projectId = parseInt(projectSelect.value || "0", 10);

                studentsContainer.innerHTML = "";
                if (teamMessage) teamMessage.innerHTML = "";
                updateSelectedCount();

                if (!projectId) {
                    studentsContainer.innerHTML = `<div class="empty-box">Select a project to view approved students.</div>`;
                    return;
                }

                // ✅ TEAM EXISTS -> SHOW MESSAGE + STOP
                if (teamProjects.includes(projectId)) {
                    if (teamMessage) {
                        teamMessage.innerHTML = `
            <div class="group-hint" style="
              padding:16px;
              border-radius:14px;
              background: rgba(34,197,94,0.15);
              border:1px solid rgba(34,197,94,0.35);
              color:#86efac;
              margin-bottom:16px;">
              ✅ Team already assigned for this project.
            </div>
          `;
                    }
                    studentsContainer.innerHTML = `<div class="empty-box">No action required.</div>`;
                    setAssignDisabled(true);
                    return;
                }

                setAssignDisabled(false);

                // ✅ SHOW ONLY APPROVED
                const filtered = applications.filter(a => a.project_id == projectId && a.status === "Approved");
                renderStudents(filtered);
            });
        }

        // Clear selection
        if (clearSelectionBtn) {
            clearSelectionBtn.addEventListener("click", () => {
                document.querySelectorAll('input[name="students[]"]').forEach(cb => (cb.checked = false));
                document.querySelectorAll('input[name="leader_id"]').forEach(r => (r.checked = false));
                resetLeaderBadges();
                updateSelectedCount();
            });
        }

        // Auto Pick (Top 8) ✅ (ID kept same to avoid HTML change)
        if (selectTopBtn) {
            selectTopBtn.addEventListener("click", () => {
                const checks = Array.from(document.querySelectorAll('input[name="students[]"]'));

                // ✅ pick first 8
                checks.forEach((cb, idx) => (cb.checked = idx < MAX_MEMBERS));

                // ✅ set leader = first selected
                const firstSelected = checks.find(cb => cb.checked);
                if (firstSelected) {
                    const sid = firstSelected.value;
                    const leaderRadio = document.querySelector(`input[name="leader_id"][value="${sid}"]`);
                    if (leaderRadio) leaderRadio.checked = true;

                    resetLeaderBadges();
                    setLeaderBadge(sid);
                }

                updateSelectedCount();
            });
        }

        // Form validation ✅ (UPDATED TO 8)
        if (groupForm) {
            groupForm.addEventListener("submit", (e) => {
                const selected = document.querySelectorAll('input[name="students[]"]:checked').length;
                const leader = document.querySelector('input[name="leader_id"]:checked');

                if (selected < 1) {
                    e.preventDefault();
                    alert("Select at least 1 student.");
                    return;
                }

                if (selected > MAX_MEMBERS) {
                    e.preventDefault();
                    alert(`Select maximum ${MAX_MEMBERS} students.`);
                    return;
                }

                if (!leader) {
                    e.preventDefault();
                    alert("Please select a Team Leader ⭐");
                    return;
                }

                // leader must also be selected
                const leaderId = leader.value;
                const leaderSelected = document.querySelector(`input[name="students[]"][value="${leaderId}"]:checked`);
                if (!leaderSelected) {
                    e.preventDefault();
                    alert("Leader must be selected as a member too.");
                    return;
                }
            });
        }

        // initial state
        updateSelectedCount();
    </script>



</body>

</html>