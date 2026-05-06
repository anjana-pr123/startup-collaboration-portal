<?php
require_once __DIR__ . '/../config/db.php';

class Payment {
    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    // Student page
    public function getByProject($project_id) {
        $stmt = $this->db->prepare("SELECT * FROM payments WHERE project_id=? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$project_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function requestPayment($project_id, $requested_by, $amount = 0) {
        // avoid duplicate pending
        $stmt = $this->db->prepare("SELECT id FROM payments WHERE project_id=? AND status='Pending' LIMIT 1");
        $stmt->execute([$project_id]);
        if ($stmt->fetch()) return false;

        $stmt = $this->db->prepare("
            INSERT INTO payments (project_id, requested_by, amount, status)
            VALUES (?, ?, ?, 'Pending')
        ");
        return $stmt->execute([$project_id, $requested_by, $amount]);
    }

    // Admin page list
    public function getAllWithDetails() {
        $stmt = $this->db->prepare("
            SELECT 
                pay.id,
                pay.project_id,
                pay.requested_by,
                pay.amount,
                pay.status,
                pay.requested_at,
                p.title AS project_title,
                s.name AS leader_name,
                s.email AS leader_email
            FROM payments pay
            JOIN projects p ON p.id = pay.project_id
            JOIN students s ON s.id = pay.requested_by
            ORDER BY pay.id DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($payment_id, $status) {
        $stmt = $this->db->prepare("
            UPDATE payments 
            SET status=?, updated_at=NOW()
            WHERE id=?
        ");
        return $stmt->execute([$status, $payment_id]);
    }

    public function getById($payment_id) {
        $stmt = $this->db->prepare("SELECT * FROM payments WHERE id=? LIMIT 1");
        $stmt->execute([$payment_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
