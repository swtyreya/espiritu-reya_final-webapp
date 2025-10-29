<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
session_start();

$userRole = $_SESSION['user']['role'] ?? null;
if (!in_array($userRole, ['staff', 'vet', 'admin'])) {
  http_response_code(403);
  echo json_encode(['error' => 'Unauthorized']);
  exit;
}

try {
  $stmt = $pdo->prepare("
    SELECT 
      a.id,
      DATE_FORMAT(a.appointment_date, '%Y-%m-%d %h:%i %p') AS appointment_date,
      a.status,
      p.pet_name,
      CONCAT(o.firstName, ' ', o.lastName) AS owner_name,
      CONCAT(v.firstName, ' ', v.lastName) AS vet_name,
      t.treatment_type
    FROM appointments a
    LEFT JOIN treatments t ON a.treatment_id = t.id
    LEFT JOIN pets p ON t.pet_id = p.id
    LEFT JOIN users o ON p.owner_id = o.id       --  pet's owner
    LEFT JOIN users v ON t.vet_id = v.id         --  vet comes from treatment table
    WHERE a.appointment_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ORDER BY a.appointment_date ASC
  ");

  $stmt->execute();
  echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode([
    'error' => 'Failed to fetch upcoming appointments',
    'details' => $e->getMessage()
  ]);
}
