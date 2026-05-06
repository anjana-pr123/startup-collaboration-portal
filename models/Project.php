<?php
require_once __DIR__ . '/../config/db.php';

class Project
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->connect();
    }

    public function add($client, $title, $description, $skills, $budget, $deadline, $client_email = null)
    {
        $sql = "INSERT INTO projects (client_name, client_email, title, description, skills, budget, deadline, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Open')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$client, $client_email, $title, $description, $skills, $budget, $deadline]);
    }


    public function getAll()
    {
        return $this->db->query("SELECT * FROM projects ORDER BY id DESC")->fetchAll();
    }
    public function updateStatus($project_id, $status)
    {
        $stmt = $this->db->prepare("UPDATE projects SET status=? WHERE id=?");
        return $stmt->execute([$status, $project_id]);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE id=? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
