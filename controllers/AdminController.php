<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../models/Team.php';
require_once __DIR__ . '/../models/ClientRequest.php';
require_once __DIR__ . '/../helpers/Mailer.php';
require_once __DIR__ . '/../models/Payment.php';


/* =========================================================
   EMAIL TEMPLATES
========================================================= */

function selectedEmailTemplate($name, $projectTitle, $role)
{
    $name = htmlspecialchars($name);
    $projectTitle = htmlspecialchars($projectTitle);
    $role = htmlspecialchars($role);

    return "
    <div style='font-family:Arial; max-width:600px; margin:auto; padding:20px; border-radius:12px; border:1px solid #e5e7eb;'>
        <h2 style='color:#111827;'>🎉 Congratulations, {$name}!</h2>
        <p style='color:#374151; font-size:15px;'>
            You have been <b>selected</b> for the project:
        </p>

        <div style='background:#f3f4f6; padding:14px; border-radius:10px;'>
            <p style='margin:0; font-size:16px; color:#111827;'><b>{$projectTitle}</b></p>
            <p style='margin:8px 0 0; color:#374151;'>Role: <b>{$role}</b></p>
        </div>

        <p style='margin-top:18px; color:#374151;'>
            Please login to your Student Portal to check details.
        </p>

        <p style='color:#6b7280; font-size:13px; margin-top:24px;'>
            — Student Project Portal (Auto Notification)
        </p>
    </div>";
}

function clientApprovedEmailTemplate($clientName, $projectTitle)
{
    $clientName = htmlspecialchars($clientName);
    $projectTitle = htmlspecialchars($projectTitle);

    return "
    <div style='font-family:Arial; max-width:600px; margin:auto; padding:20px; border-radius:12px; border:1px solid #e5e7eb;'>
        <h2 style='color:#111827;'>✅ Project Request Approved</h2>

        <p style='color:#374151; font-size:15px;'>
            Hello <b>{$clientName}</b>,
        </p>

        <p style='color:#374151; font-size:15px;'>
            Your project request has been <b>approved</b> by our admin team.
        </p>

        <div style='background:#f3f4f6; padding:14px; border-radius:10px; margin:15px 0;'>
            <p style='margin:0; font-size:15px; color:#111827;'>
                🎯 Project Title: <b>{$projectTitle}</b>
            </p>
        </div>

        <p style='color:#374151; font-size:15px;'>
            Your project is now visible to students and applications will begin shortly.
        </p>

        <p style='color:#6b7280; font-size:13px; margin-top:24px;'>
            — Student Project Portal
        </p>
    </div>";
}
function paymentApprovedEmailTemplate($name, $projectTitle, $amount)
{
    $name = htmlspecialchars($name);
    $projectTitle = htmlspecialchars($projectTitle);
    $amount = htmlspecialchars($amount);

    return "
    <div style='font-family:Arial; max-width:600px; margin:auto; padding:20px; border-radius:12px; border:1px solid #e5e7eb;'>
        <h2 style='color:#111827;'> Payment Approved</h2>
        <p style='color:#374151;'>Hello <b>{$name}</b>,</p>
        <p style='color:#374151;'>Your payment request has been <b>approved</b>.</p>
        <div style='background:#f3f4f6; padding:14px; border-radius:10px;'>
            <p style='margin:0; color:#111827;'><b>Project:</b> {$projectTitle}</p>
            <p style='margin:8px 0 0; color:#111827;'><b>Amount:</b> ₹{$amount}</p>
        </div>
        <p style='color:#6b7280; font-size:13px; margin-top:24px;'>— Student Project Portal</p>
    </div>";
}
function clientProjectCompletedEmailTemplate($clientName, $projectTitle, $amount = null)
{
    $clientName    = htmlspecialchars($clientName);
    $projectTitle  = htmlspecialchars($projectTitle);
    $amountText    = ($amount !== null && $amount !== '')
        ? "<p style='margin:8px 0 0; color:#111827; font-size:15px;'><b>Amount Due:</b> ₹" . htmlspecialchars($amount) . "</p>"
        : "";

    return "
    <div style='font-family:Arial; max-width:600px; margin:auto; padding:20px; border-radius:12px; border:1px solid #e5e7eb;'>
        <h2 style='color:#111827;'>✅ Project Completed – Payment Required</h2>

        <p style='color:#374151; font-size:15px;'>Hello <b>{$clientName}</b>,</p>

        <p style='color:#374151; font-size:15px;'>
            Your project <b>{$projectTitle}</b> has been marked as <b>Completed</b> by the student team.
        </p>

        <div style='background:#f3f4f6; padding:14px; border-radius:10px; margin:14px 0;'>
            <p style='margin:0; color:#111827; font-size:15px;'><b>Project:</b> {$projectTitle}</p>
            {$amountText}

            <hr style='margin:10px 0; border:none; border-top:1px solid #e5e7eb;'>

            <p style='margin:0; color:#111827; font-size:15px;'><b>Account Name:</b> Start Up Collaboration Portal</p>
            <p style='margin:0; color:#111827; font-size:15px;'><b>Account Number:</b> 1234567890</p>
            <p style='margin:0; color:#111827; font-size:15px;'><b>Bank:</b> Swiss Bank</p>
            <p style='margin:0; color:#111827; font-size:15px;'><b>UPI ID:</b> startup@upi</p>
        </div>

        <p style='color:#374151; font-size:15px;'>
            The admin has <b>approved the payment request</b>. Please proceed with the payment at your earliest convenience.
        </p>

        <p style='color:#374151; font-size:15px;'>
            If you need any clarification or want to request changes, please contact admin.
        </p>

        <p style='color:#6b7280; font-size:13px; margin-top:24px;'>
            — Student Project Portal
        </p>
    </div>";
}


/* =========================================================
   ADD PROJECT (ADMIN MANUAL)
========================================================= */
if (isset($_POST['add_project'])) {

    $client = $_POST['client_name'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $skills = $_POST['skills'];
    $budget = $_POST['budget'];
    $deadline = $_POST['deadline'];

    $project = new Project();
    $project->add($client, $title, $description, $skills, $budget, $deadline);

    header("Location: ../views/admin/dashboard.php?tab=dashboard");
    exit();
}

/* =========================================================
   APPLICATION APPROVE/REJECT
========================================================= */
$appModel = new Application();

if (isset($_GET['approve'])) {
    $appModel->updateStatus((int)$_GET['approve'], 'Approved');
    header("Location: ../views/admin/dashboard.php?tab=applications");
    exit();
}

if (isset($_GET['reject'])) {
    $appModel->updateStatus((int)$_GET['reject'], 'Rejected');
    header("Location: ../views/admin/dashboard.php?tab=applications");
    exit();
}

/* =========================================================
   CLIENT REQUEST APPROVE/REJECT + CLIENT EMAIL
========================================================= */
if (isset($_GET['approve_request'])) {
    $id = (int) $_GET['approve_request'];

    $cr = new ClientRequest();
    $req = $cr->getById($id);

    if ($req) {
        $projectModel = new Project();

        $projectTitle = "Client Project - " . $req['client_name'];

        // 1) Create project from client request
        $projectModel->add(
            $req['client_name'],
            $projectTitle,
            $req['requirement'],
            $req['skills'],
            $req['budget'],
            $req['deadline'],
            $req['email']
        );

        // 2) Update request status
        $cr->updateStatus($id, "Approved");

        // 3) Email client
        $subject = " Your Project Request Has Been Approved";
        $body    = clientApprovedEmailTemplate($req['client_name'], $projectTitle);

        Mailer::send($req['email'], $subject, $body);
    }

    header("Location: ../views/admin/dashboard.php?tab=clientRequests");
    exit();
}

if (isset($_GET['reject_request'])) {
    $id = (int) $_GET['reject_request'];

    $cr = new ClientRequest();
    $req = $cr->getById($id);

    // Update status
    $cr->updateStatus($id, "Rejected");

    // (Optional) You can email client for rejection later.

    header("Location: ../views/admin/dashboard.php?tab=clientRequests");
    exit();
}

/* =========================================================
   CREATE GROUP (TEAM) + STUDENT EMAIL
   Rules: 1–4 members, 1 leader
========================================================= */
if (isset($_POST['assign_group'])) {

    $project_id = (int)($_POST['project_id'] ?? 0);
    $students   = $_POST['students'] ?? [];
    $leader_id  = (int)($_POST['leader_id'] ?? 0);

    if ($project_id <= 0) {
        header("Location: ../views/admin/dashboard.php?tab=createGroup&error=project");
        exit();
    }

    if (count($students) < 1 || count($students) > 8) {
        header("Location: ../views/admin/dashboard.php?tab=createGroup&error=size");
        exit();
    }

    $students_int = array_map('intval', $students);

    if ($leader_id <= 0 || !in_array($leader_id, $students_int, true)) {
        header("Location: ../views/admin/dashboard.php?tab=createGroup&error=leader");
        exit();
    }

    $teamModel = new Team();

    // Prevent overwriting existing team for same project
    if ($teamModel->teamExists($project_id)) {
        header("Location: ../views/admin/dashboard.php?tab=createGroup&error=exists");
        exit();
    }

    // Insert team rows + approve apps (safety)
    foreach ($students_int as $sid) {
        $isLeader = ($sid === $leader_id) ? 1 : 0;
        $teamModel->addMember($project_id, $sid, $isLeader);

        // ensure their application stays Approved
        $appModel->approveByStudentProject($sid, $project_id);
    }

    // Fetch project title for email
    $db = (new Database())->connect();

    $projectTitle = "Project";
    $stmt = $db->prepare("SELECT title FROM projects WHERE id = ? LIMIT 1");
    $stmt->execute([$project_id]);
    $proj = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($proj && !empty($proj['title'])) {
        $projectTitle = $proj['title'];
    }

    // Fetch selected students emails
    $in = implode(',', array_fill(0, count($students_int), '?'));
    $stmt = $db->prepare("SELECT id, name, email FROM students WHERE id IN ($in)");
    $stmt->execute($students_int);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Send email to selected students
    foreach ($rows as $s) {
        $role = ((int)$s['id'] === $leader_id) ? "Team Leader ⭐" : "Team Member";
        $subject = " Selected for Project: " . $projectTitle;
        $body = selectedEmailTemplate($s['name'], $projectTitle, $role);

        Mailer::send($s['email'], $subject, $body);
    }
    // ===============================
// EMAIL CLIENT THAT TEAM IS READY
// ===============================

// get project info including client email
$stmt = $db->prepare("SELECT title, client_name, client_email FROM projects WHERE id=? LIMIT 1");
$stmt->execute([$project_id]);
$projectRow = $stmt->fetch(PDO::FETCH_ASSOC);

// get leader email
$stmt = $db->prepare("SELECT name, email FROM students WHERE id=? LIMIT 1");
$stmt->execute([$leader_id]);
$leader = $stmt->fetch(PDO::FETCH_ASSOC);

if ($projectRow && !empty($projectRow['client_email']) && $leader) {

    $subject = "🚀 Team Assigned to Your Project";

    $body = "
    <div style='font-family:Arial;max-width:600px;margin:auto;padding:20px;border:1px solid #e5e7eb;border-radius:12px;'>

        <h2 style='color:#111827;'>🚀 Team Assigned to Your Project</h2>

        <p>Hello <b>{$projectRow['client_name']}</b>,</p>

        <p>
        Your project <b>{$projectRow['title']}</b> has now been assigned to a student development team.
        </p>

        <p>
        This is a major project and development will begin shortly.
        </p>

        <div style='background:#f3f4f6;padding:14px;border-radius:10px;margin-top:10px;'>
        <b>Team Leader Contact</b><br>
        {$leader['name']}<br>
        {$leader['email']}
        </div>

        <p style='margin-top:15px;'>
        You may communicate with the team leader for project discussions and updates.
        </p>

        <p style='margin-top:20px;color:#6b7280;font-size:13px;'>
        — Student Project Portal
        </p>

    </div>
    ";

    Mailer::send($projectRow['client_email'], $subject, $body);
}

    header("Location: ../views/admin/dashboard.php?tab=createGroup&success=1");
    exit();
}
// -----------------------------
// PAYMENT APPROVE / REJECT (ADMIN)
// -----------------------------
if (isset($_GET['approve_payment'])) {
    $payment_id = (int)$_GET['approve_payment'];

    $paymentModel = new Payment();
    $db = (new Database())->connect();

    // ✅ fetch leader + project + client email
    $stmt = $db->prepare("
        SELECT 
            pay.id, pay.amount, pay.status, pay.project_id,
            p.title AS project_title,
            p.client_name,
            p.client_email,
            s.name AS leader_name,
            s.email AS leader_email
        FROM payments pay
        JOIN projects p ON p.id = pay.project_id
        JOIN students s ON s.id = pay.requested_by
        WHERE pay.id=? LIMIT 1
    ");
    $stmt->execute([$payment_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // 1) update payment status
        $paymentModel->updateStatus($payment_id, "Approved");

        // 2) email leader
        $subjectLeader = "✅ Payment Approved";
        $bodyLeader = paymentApprovedEmailTemplate($row['leader_name'], $row['project_title'], $row['amount']);
        Mailer::send($row['leader_email'], $subjectLeader, $bodyLeader);

        // 3) ✅ email client (only if client_email exists)
        if (!empty($row['client_email'])) {
            $subjectClient = "✅ Project Completed: " . $row['project_title'];
            $bodyClient = clientProjectCompletedEmailTemplate($row['client_name'], $row['project_title'], $row['amount']);
            Mailer::send($row['client_email'], $subjectClient, $bodyClient);
        }
    }

    header("Location: ../views/admin/dashboard.php?tab=payments");
    exit();
}


if (isset($_GET['reject_payment'])) {
    $payment_id = (int)$_GET['reject_payment'];

    $paymentModel = new Payment();
    $paymentModel->updateStatus($payment_id, "Rejected");

    header("Location: ../views/admin/dashboard.php?tab=payments");
    exit();
}
// -----------------------------
// NOTIFY STUDENTS AFTER PAYMENT RECEIVED
// -----------------------------
if (isset($_GET['notify_students_payment'])) {

    $payment_id = (int)$_GET['notify_students_payment'];
    $db = (new Database())->connect();

    // Get project info
    $stmt = $db->prepare("
        SELECT pay.project_id, p.title
        FROM payments pay
        JOIN projects p ON p.id = pay.project_id
        WHERE pay.id=?
        LIMIT 1
    ");
    $stmt->execute([$payment_id]);
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($payment) {

        $project_id = $payment['project_id'];
        $project_title = $payment['title'];

        // get all students in the team
        $stmt = $db->prepare("
    SELECT s.name, s.email
    FROM team t
    JOIN students s ON s.id = t.student_id
    WHERE t.project_id = ?
");

        $stmt->execute([$project_id]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($students as $stu) {

            $subject = "Payment Received - {$project_title}";

            $body = "
            <div style='font-family:Arial'>
            <h2>Payment Received</h2>

            <p>Dear {$stu['name']},</p>

            <p>
            The client payment for the project 
            <b>{$project_title}</b> has been successfully received.
            </p>

            <p>
            The payment will be transferred to your <b>Team Leader</b>.
            Please collect your share from the team leader.
            </p>

            <p>
            Thank you for your work on the project.
            </p>

            <br>
            <small>Student Project Portal</small>
            </div>
            ";

            Mailer::send($stu['email'], $subject, $body);
        }
    }

    header("Location: ../views/admin/dashboard.php?tab=payments&notified=1");
    exit();
}