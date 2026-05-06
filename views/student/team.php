<?php
session_start();
if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit();
}

require_once "../../models/Team.php";
require_once "../../models/Project.php";
require_once "../../models/Payment.php";

$student_id = (int)$_SESSION['student_id'];

$teamModel = new Team();
$projectIds = $teamModel->getProjectIdsForStudent($student_id); // ✅ MULTIPLE

$noTeam = empty($projectIds);

$projectModel = new Project();
$paymentModel = new Payment();
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>My Team</title>
  <style>
    body {
      margin: 0;
      font-family: "Poppins", system-ui;
      background: #f8fafc;
      color: #1f2937;
    }

    .team-container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .top-nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 22px;
    }

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      color: #2563eb;
      padding: 8px 14px;
      border-radius: 10px;
      background: #eff6ff;
    }

    .back-link:hover {
      background: #dbeafe;
    }

    .student-name {
      font-size: 14px;
      color: #6b7280;
    }

    .page-title {
      font-size: 28px;
      font-weight: 600;
      margin-bottom: 6px;
    }

    .page-subtitle {
      color: #6b7280;
      margin-bottom: 30px;
    }

    .team-card {
      background: #fff;
      border-radius: 16px;
      padding: 28px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, .06);
      margin-bottom: 24px;
    }

    .project-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
    }

    .project-title {
      font-size: 20px;
      font-weight: 600;
      line-height: 1.3;
    }

    .note {
      margin-top: 12px;
      color: #6b7280;
      font-size: 14px;
    }

    .project-status {
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 13px;
      font-weight: 500;
      white-space: nowrap;
    }

    .status-open {
      background: #e0f2fe;
      color: #0369a1;
    }

    .status-progress {
      background: #fef3c7;
      color: #92400e;
    }

    .status-completed {
      background: #dcfce7;
      color: #166534;
    }

    .members-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 18px;
      margin-top: 18px;
    }

    .member-card {
      background: #f9fafb;
      border-radius: 14px;
      padding: 18px;
      border: 1px solid #e5e7eb;
      transition: .25s;
    }

    .member-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, .06);
    }

    .member-name {
      font-weight: 600;
      font-size: 16px;
      margin-bottom: 6px;
    }

    .member-meta {
      font-size: 13px;
      color: #6b7280;
      line-height: 1.5;
    }

    .leader-badge {
      display: inline-block;
      margin-top: 10px;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 500;
      background: #ede9fe;
      color: #5b21b6;
    }

    .divider {
      height: 1px;
      background: #e5e7eb;
      margin: 22px 0;
      opacity: .9;
    }

    .section-title {
      margin-top: 16px;
      margin-bottom: 10px;
      font-size: 16px;
      font-weight: 600;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 180px;
      gap: 12px;
      margin-top: 10px;
    }

    label {
      font-size: 13px;
      color: #374151;
      font-weight: 500;
      display: block;
      margin-bottom: 6px;
    }

    select {
      width: 100%;
      padding: 11px 12px;
      border-radius: 12px;
      border: 1px solid #e5e7eb;
      background: #fff;
      outline: none;
      font-size: 14px;
    }

    select:focus {
      border-color: #93c5fd;
      box-shadow: 0 0 0 3px rgba(147, 197, 253, .35);
    }

    .actions {
      margin-top: 14px;
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      align-items: center;
    }

    .btn {
      border: none;
      border-radius: 12px;
      padding: 12px 16px;
      font-size: 14px;
      cursor: pointer;
      font-weight: 600;
      transition: .2s;
    }

    .btn-primary {
      background: #2563eb;
      color: #fff;
    }

    .btn-primary:hover {
      background: #1d4ed8;
    }

    .btn-success {
      background: #16a34a;
      color: #fff;
    }

    .btn-success:hover {
      background: #15803d;
    }

    .btn-disabled {
      background: #e5e7eb;
      color: #9ca3af;
      cursor: not-allowed;
    }

    .payment-box {
      margin-top: 20px;
      background: #f1f5f9;
      padding: 18px;
      border-radius: 14px;
      border: 1px dashed #cbd5f5;
    }

    .payment-title {
      font-weight: 600;
      margin-bottom: 10px;
    }

    .payment-status {
      font-size: 14px;
      color: #475569;
    }

    .payment-pending {
      color: #b45309;
      font-weight: 600;
    }

    .payment-approved {
      color: #15803d;
      font-weight: 600;
    }

    @media (max-width:600px) {
      .project-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .form-row {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>

  <div class="team-container">

    <div class="top-nav">
      <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
      <div class="student-name"><?= htmlspecialchars($_SESSION['student_name']) ?></div>
    </div>

    <h1 class="page-title">My Team</h1>
    <p class="page-subtitle">
      Welcome, <b><?= htmlspecialchars($_SESSION['student_name']) ?></b> • View team, status, and payment request.
    </p>

    <?php if ($noTeam): ?>
      <div class="team-card" style="text-align:center; padding:50px 30px;">
        <div style="font-size:48px; margin-bottom:16px;">👥</div>
        <h2 style="margin:0 0 10px; font-size:22px;">No Team Assigned Yet</h2>
        <p class="note" style="max-width:520px; margin:0 auto 24px;">
          You haven’t been added to any project team yet.
          Once the admin creates a group, it will appear here automatically.
        </p>
        <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
          <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
          <a href="projects.php" class="btn" style="background:#f1f5f9; color:#2563eb; border:1px solid #dbeafe;">
            View Projects
          </a>
        </div>
      </div>
    <?php endif; ?>

    <?php foreach ($projectIds as $project_id): ?>
      <?php
      $project_id = (int)$project_id;

      $members = $teamModel->getMembersByProject($project_id);
      $isLeader = $teamModel->isLeader($project_id, $student_id);

      $project = $projectModel->getById($project_id);
      if (!$project) continue;

      $payment = $paymentModel->getByProject($project_id);
      $paymentStatus = $payment['status'] ?? null;
      $locked = ($paymentStatus === 'Approved'); // ✅ lock leader actions after approval
      $statusClass = 'status-open';
      if (($project['status'] ?? '') === 'In Progress') $statusClass = 'status-progress';
      if (($project['status'] ?? '') === 'Completed')   $statusClass = 'status-completed';
      ?>

      <div class="team-card">

        <div class="project-header">
          <div class="project-title">
            <?= htmlspecialchars($project['title']) ?>

            <div class="note" style="margin-top:6px;">
              Project ID: <?= $project_id ?>
            </div>

            <div class="note">
              Client Email: <?= htmlspecialchars($project['client_email'] ?? 'N/A') ?>
            </div>

            <div class="note">
              Description: <?= htmlspecialchars($project['description'] ?? 'No description provided') ?>
            </div>
          </div>

          <span class="project-status <?= $statusClass ?>">
            <?= htmlspecialchars($project['status'] ?? 'Open') ?>
          </span>
        </div>

        <div class="section-title">Team Members</div>

        <div class="members-grid">
          <?php foreach ($members as $m): ?>
            <div class="member-card">
              <div class="member-name"><?= htmlspecialchars($m['name']) ?></div>
              <div class="member-meta">
                Dept: <?= htmlspecialchars($m['department']) ?><br>
                Email: <?= htmlspecialchars($m['email']) ?>
              </div>

              <?php if (!empty($m['is_leader'])): ?>
                <span class="leader-badge">Team Leader ⭐</span>
              <?php else: ?>
                <div class="member-meta" style="margin-top:10px;">Team Member</div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="divider"></div>

        <?php if ($isLeader): ?>
          <div class="section-title">Leader Controls</div>

          <!-- Update Status -->
          <form method="POST" action="../../controllers/StudentController.php">
            <input type="hidden" name="project_id" value="<?= $project_id ?>">
            <label>Update Project Status</label>

            <div class="form-row">
              <select name="status" required <?= $locked ? 'disabled' : '' ?>>
                <option value="In Progress" <?= ($project['status'] ?? '') === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="Completed" <?= ($project['status'] ?? '') === 'Completed' ? 'selected' : '' ?>>Completed</option>
              </select>

              <button class="btn <?= $locked ? 'btn-disabled' : 'btn-primary' ?>"
                name="update_project_status"
                <?= $locked ? 'disabled' : '' ?>>
                <?= $locked ? 'Locked ✅' : 'Update' ?>
              </button>
            </div>

            <?php if ($locked): ?>
              <p class="note" style="margin-top:10px; color:#166534;">
                ✅ Payment approved. Actions are locked for this project.
              </p>
            <?php endif; ?>
          </form>

          <!-- Payment Request -->
          <form method="POST" action="../../controllers/StudentController.php">
            <input type="hidden" name="project_id" value="<?= $project_id ?>">

            <div class="actions">
              <?php if ($locked): ?>
                <button class="btn btn-disabled" disabled>Locked ✅</button>

              <?php elseif (($project['status'] ?? '') !== 'Completed'): ?>
                <button class="btn btn-disabled" disabled>Complete to Request</button>

              <?php elseif ($paymentStatus === 'Pending'): ?>
                <button class="btn btn-disabled" disabled>Pending ⏳</button>

              <?php elseif ($paymentStatus === 'Approved'): ?>
                <button class="btn btn-disabled" disabled>Approved ✅</button>

              <?php else: ?>
                <button class="btn btn-success" name="request_payment">Request Payment</button>
              <?php endif; ?>
            </div>
          </form>

        <?php else: ?>
          <div class="section-title">Info</div>

          <?php if ($paymentStatus === 'Approved'): ?>
            <div class="payment-box" style="background:#ecfdf5; border:1px solid #a7f3d0;">
              <div class="payment-title" style="color:#065f46;">✅ Payment Approved</div>
              <p class="note" style="margin:0; color:#065f46;">
                Payment has been approved. Please contact your <b>Team Leader</b> for details.
              </p>
            </div>
          <?php elseif ($paymentStatus === 'Pending'): ?>
            <div class="payment-box" style="background:#fff7ed; border:1px solid #fed7aa;">
              <div class="payment-title" style="color:#9a3412;">⏳ Payment Pending</div>
              <p class="note" style="margin:0; color:#9a3412;">
                The Team Leader requested payment. Waiting for admin approval.
              </p>
            </div>
          <?php else: ?>
            <p class="note">Only the <b>Team Leader</b> can update status and request payment.</p>
          <?php endif; ?>

        <?php endif; ?>

      </div>
    <?php endforeach; ?>

  </div>
</body>

</html>