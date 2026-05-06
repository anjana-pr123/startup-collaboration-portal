<?php
require_once __DIR__ . '/../config/db.php';

class Team
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->connect();
    }

    public function teamExists($project_id)
    {
        $stmt = $this->db->prepare("SELECT id FROM team WHERE project_id=? LIMIT 1");
        $stmt->execute([$project_id]);
        return $stmt->rowCount() > 0;
    }

    public function clearProjectTeam($project_id)
    {
        $stmt = $this->db->prepare("DELETE FROM team WHERE project_id=?");
        return $stmt->execute([$project_id]);
    }

    public function addMember($project_id, $student_id, $is_leader)
    {
        $stmt = $this->db->prepare("INSERT INTO team (project_id, student_id, is_leader) VALUES (?, ?, ?)");
        return $stmt->execute([$project_id, $student_id, $is_leader]);
    }

    /**
     * ✅ NEW: Return ONLY active project (not Completed)
     * If project is Completed -> returns 0
     */
    public function getActiveProjectIdForStudent($student_id)
    {
        $sql = "
            SELECT t.project_id
            FROM team t
            JOIN projects p ON p.id = t.project_id
            WHERE t.student_id = ?
              AND (p.status IS NULL OR p.status != 'Completed')
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$student_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? (int)$row['project_id'] : 0;
    }

    /**
     * (Optional) Keep old function if other pages call it
     * But better to migrate your pages to getActiveProjectIdForStudent()
     */
    public function getProjectIdForStudent($student_id)
    {
        $stmt = $this->db->prepare("SELECT project_id FROM team WHERE student_id=? LIMIT 1");
        $stmt->execute([$student_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (int)$row['project_id'] : 0;
    }

    public function getMembersByProject($project_id)
    {
        $stmt = $this->db->prepare("
            SELECT t.student_id, t.is_leader, s.name, s.department, s.email, s.skills
            FROM team t
            JOIN students s ON s.id = t.student_id
            WHERE t.project_id=?
            ORDER BY t.is_leader DESC, s.name ASC
        ");
        $stmt->execute([$project_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function isLeader($project_id, $student_id)
    {
        $stmt = $this->db->prepare("SELECT id FROM team WHERE project_id=? AND student_id=? AND is_leader=1 LIMIT 1");
        $stmt->execute([$project_id, $student_id]);
        return $stmt->fetch() ? true : false;
    }

    public function getTeamsSummary()
    {
        $sql = "SELECT 
                    t.project_id,
                    p.title AS project_title,
                    p.status AS project_status,
                    COUNT(t.student_id) AS total_members,
                    MAX(CASE WHEN t.is_leader = 1 THEN s.name END) AS leader_name,
                    MAX(CASE WHEN t.is_leader = 1 THEN s.email END) AS leader_email
                FROM team t
                JOIN projects p ON p.id = t.project_id
                JOIN students s ON s.id = t.student_id
                GROUP BY t.project_id, p.title, p.status
                ORDER BY t.project_id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTeamSize($project_id)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) AS cnt FROM team WHERE project_id=?");
        $stmt->execute([$project_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (int)$row['cnt'] : 0;
    }
    public function getProjectIdsForStudent($student_id)
    {
        $stmt = $this->db->prepare("SELECT project_id FROM team WHERE student_id=? ORDER BY project_id DESC");
        $stmt->execute([$student_id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN); // returns array of project_ids
    }
}
