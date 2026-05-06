<?php
require_once __DIR__ . '/../config/db.php';

class ClientRequest {
  private $db;

  public function __construct() {
    $this->db = (new Database())->connect();
  }

  public function create($data) {
    $sql = "INSERT INTO client_requests
      (client_name, company, email, phone, requirement, skills, budget, deadline, status)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
      $data['client_name'], $data['company'], $data['email'], $data['phone'],
      $data['requirement'], $data['skills'], $data['budget'], $data['deadline']
    ]);
  }

  public function getAll() {
    $sql = "SELECT * FROM client_requests ORDER BY id DESC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
  }

  public function getById($id) {
    $stmt = $this->db->prepare("SELECT * FROM client_requests WHERE id=?");
    $stmt->execute([$id]);
    return $stmt->fetch();
  }

  public function updateStatus($id, $status) {
    $stmt = $this->db->prepare("UPDATE client_requests SET status=? WHERE id=?");
    return $stmt->execute([$status, $id]);
  }
}

