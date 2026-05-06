<?php
require_once __DIR__ . '/../config/db.php';

class Application
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->connect();
    }

    public function apply($student_id, $project_id)
    {
        if ($this->alreadyApplied($student_id, $project_id)) {
            return "already";
        }

        // ✅ Block only if student already has an APPROVED + NOT COMPLETED project
        if ($this->hasActiveApprovedProject($student_id)) {
            return "approved_exists";
        }

        $sql = "INSERT INTO applications (student_id, project_id, status)
                VALUES (?, ?, 'Pending')";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$student_id, $project_id]);
    }

    public function alreadyApplied($student_id, $project_id)
    {
        $sql = "SELECT id 
                FROM applications 
                WHERE student_id = ? AND project_id = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$student_id, $project_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll()
    {
        $sql = "SELECT 
                    a.id,
                    a.student_id,
                    a.project_id,
                    s.name AS student_name,
                    s.email AS student_email,
                    p.title AS project_title,
                    a.status
                FROM applications a
                JOIN students s ON a.student_id = s.id
                JOIN projects p ON a.project_id = p.id
                ORDER BY a.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status)
    {
        $sql = "UPDATE applications SET status = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $id]);
    }

    /**
     * OLD (kept for compatibility)
     * ✅ Approved project exists (even if completed)
     */
    public function hasApprovedProject($student_id)
    {
        $sql = "SELECT id
                FROM applications
                WHERE student_id = ?
                  AND status = 'Approved'
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$student_id]);

        return $stmt->rowCount() > 0;
    }

    /**
     * ✅ NEW: Approved project exists AND project is NOT Completed
     * This is the correct rule for blocking applying again.
     */
   public function hasActiveApprovedProject($student_id)
{
    $sql = "SELECT COUNT(*) as total
            FROM applications a
            JOIN projects p ON a.project_id = p.id
            WHERE a.student_id = ?
            AND a.status = 'Approved'
            AND p.status IN ('Open','In Progress')";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$student_id]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'] > 0;
}
    public function countApprovedByProject($project_id)
    {
        $sql = "SELECT COUNT(*) 
                FROM applications
                WHERE project_id = ?
                  AND status = 'Approved'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$project_id]);

        return $stmt->fetchColumn();
    }
    public function projectAlreadyAssigned($project_id)
{
    $sql = "SELECT COUNT(*) as total
            FROM applications
            WHERE project_id = ?
            AND status = 'Approved'";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$project_id]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'] > 0;
}

    public function approveByStudentProject($student_id, $project_id)
    {
        $sql = "UPDATE applications SET status='Approved' WHERE student_id=? AND project_id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$student_id, $project_id]);
    }
}
