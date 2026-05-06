

<?php
session_start();

// Admin login check
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: ../login.php");
    exit();
}

// Correct DB include
include '../../db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $project_id = intval($_POST['project_id']);
    $group_size = intval($_POST['group_size']);

    // Check if project is already allocated
    $stmt = $conn->prepare("SELECT allocated FROM projects WHERE id=?");
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $allocated = $stmt->get_result()->fetch_assoc()['allocated'];

    if ($allocated) {
        $message = "Students already allocated for this project!";
    } else {
        // Get random students who applied
        $stmt = $conn->prepare("SELECT student_id FROM applications WHERE project_id=? AND status='pending' ORDER BY RAND() LIMIT ?");
        $stmt->bind_param("ii", $project_id, $group_size);
        $stmt->execute();
        $result = $stmt->get_result();

        $selected_students = [];
        while ($row = $result->fetch_assoc()) {
            $selected_students[] = $row['student_id'];
        }

        if (empty($selected_students)) {
            $message = "No students applied for this project!";
        } else {
            // Insert into team
            $stmt_insert = $conn->prepare("INSERT INTO team (project_id, student_id) VALUES (?, ?)");
            foreach ($selected_students as $student_id) {
                $stmt_insert->bind_param("ii", $project_id, $student_id);
                $stmt_insert->execute();
            }

            // Update applications
            $ids = implode(',', $selected_students);
            $conn->query("UPDATE applications SET status='approved' WHERE project_id=$project_id AND student_id IN ($ids)");
            $conn->query("UPDATE applications SET status='rejected' WHERE project_id=$project_id AND status='pending'");

            // Mark project allocated
            $conn->query("UPDATE projects SET allocated=1 WHERE id=$project_id");

            $message = "Students allocated successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Allocate Students</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #020617, #0f172a, #1e293b);
            color: white;
            padding: 40px;
        }
        h2 { color: #38bdf8; }
        form { background: rgba(255,255,255,0.08); padding: 30px; border-radius: 15px; max-width: 500px; }
        select, button { padding: 10px 15px; margin: 10px 0; border-radius: 8px; border: none; }
        button { background: linear-gradient(135deg, #38bdf8, #6366f1); color: white; cursor: pointer; }
        button:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.4); }
        .message { margin: 15px 0; font-weight: bold; }
    </style>
</head>
<body>

<h2>Allocate Students to Project</h2>

<?php if(!empty($message)) echo "<div class='message'>{$message}</div>"; ?>

<form method="POST">
    <label>Project:</label><br>
    <select name="project_id" required>
        <?php
        $res = $conn->query("SELECT id, title FROM projects");
        while($row = $res->fetch_assoc()){
            echo "<option value='{$row['id']}'>{$row['title']}</option>";
        }
        ?>
    </select><br>

    <label>Group Size:</label><br>
    <select name="group_size" required>
        <option value="3">3 Students</option>
        <option value="4">4 Students</option>
        <option value="5">5 Students</option>
    </select><br>

    <button type="submit">Allocate Students</button>
</form>

</body>
</html>
