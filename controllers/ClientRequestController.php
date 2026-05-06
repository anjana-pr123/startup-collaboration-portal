<?php
require_once __DIR__ . '/../models/ClientRequest.php';

if (isset($_POST['submit_request'])) {

  $data = [
    'client_name' => trim($_POST['client_name']),
    'company' => trim($_POST['company'] ?? ''),
    'email' => trim($_POST['email']),
    'phone' => trim($_POST['phone']),
    'requirement' => trim($_POST['requirement']),
    'skills' => trim($_POST['skills'] ?? ''), // optional now
    'budget' => trim($_POST['budget']),
    'deadline' => trim($_POST['deadline']),
  ];
  
  if ($_POST['email'] !== ($_POST['confirm_email'] ?? '')) {
    header("Location: ../index.php?request=email_mismatch#client-request");
    exit();
  }
  // backend mandatory validation (skills removed)
  foreach (['client_name', 'email', 'phone', 'requirement', 'budget', 'deadline'] as $k) {
    if (empty($data[$k])) {
      header("Location: ../views/client/request.php?error=empty");
      exit();
    }
  }

  $req = new ClientRequest();
  $req->create($data);

  header("Location: ../index.php?request=success#client-request");
  exit();
}
