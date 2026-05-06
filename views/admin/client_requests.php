<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Client Requests</title>

<style>
/* ===== PREMIUM ADMIN UI ===== */

.admin-container {
    display: flex;
    min-height: 100vh;
    background: linear-gradient(135deg, #020617, #0f172a, #1e293b);
    font-family: 'Segoe UI', sans-serif;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px);
    border-right: 1px solid rgba(255,255,255,0.1);
    padding: 25px;
    box-shadow: 5px 0 20px rgba(0,0,0,0.4);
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
    background: rgba(255,255,255,0.05);
    transition: all 0.3s ease;
}

.sidebar a:hover {
    background: linear-gradient(135deg, #38bdf8, #6366f1);
    transform: translateX(8px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
}

/* Main Content */
.main-content {
    flex: 1;
    padding: 40px;
    color: white;
}

.main-content h2 {
    margin-bottom: 25px;
    font-size: 26px;
    color: #e0e7ff;
}

/* ===== ADMIN TABLE (CARD STYLE) ===== */

.admin-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 14px;
}

.admin-table th {
    padding: 14px 18px;
    font-size: 13px;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #c7d2fe;
}

.admin-table tr {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    transition: 0.3s ease;
}

.admin-table tr:hover {
    transform: translateY(-4px);
    background: rgba(255,255,255,0.14);
    box-shadow: 0 14px 35px rgba(0,0,0,0.45);
}

.admin-table td {
    padding: 16px 18px;
    color: #f8fafc;
    font-size: 15px;
}

.admin-table tr td:first-child {
    border-top-left-radius: 16px;
    border-bottom-left-radius: 16px;
}

.admin-table tr td:last-child {
    border-top-right-radius: 16px;
    border-bottom-right-radius: 16px;
}

/* Empty state */
.empty-row td {
    text-align: center;
    color: #cbd5f5;
    font-style: italic;
}
</style>
</head>

<body>

<div class="admin-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <!-- FIXED LINK -->
        <a href="/views/admin/dashboard.php">📊 Dashboard</a>
        
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Client Request Details</h2>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Client Name</th>
                    <th>Email</th>
                    <th>Project Title</th>
                    <th>Description</th>
                    <th>Budget</th>
                </tr>
            </thead>
            <tbody>

            <?php if (!empty($responses)): ?>
                <?php foreach ($responses as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row[1] ?? '') ?></td>
                        <td><?= htmlspecialchars($row[2] ?? '') ?></td>
                        <td><?= htmlspecialchars($row[3] ?? '') ?></td>
                        <td><?= htmlspecialchars($row[4] ?? '') ?></td>
                        <td><?= htmlspecialchars($row[5] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="empty-row">
                    <td colspan="5">No client requests found</td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>

    </div>
</div>

</body>
</html>
