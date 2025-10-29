<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing appointment ID']);
    exit;
}

$fields = [];
$params = [];

if (isset($data['appointment_date'])) { $fields[] = 'appointment_date = ?'; $params[] = $data['appointment_date']; }
if (isset($data['status'])) { $fields[] = 'status = ?'; $params[] = $data['status']; }
if (isset($data['pet_id'])) { $fields[] = 'pet_id = ?'; $params[] = $data['pet_id']; }
if (isset($data['reason'])) { $fields[] = 'reason = ?'; $params[] = $data['reason']; }

if (empty($fields)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No fields to update']);
    exit;
}

$params[] = $data['id'];
$sql = 'UPDATE appointments SET ' . implode(', ', $fields) . ' WHERE id = ?';

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    //  Log update to activity_logs
    $apptId = $data['id'];
    $status = $data['status'] ?? 'unspecified';
    $actor = ($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? '');
    $role = $_SESSION['user']['role'] ?? 'system';

    $action = "Updated appointment #{$apptId} (Status: {$status})}";
    log_activity($pdo, $action);


    echo json_encode(['success' => true, 'message' => 'Appointment updated successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Update failed', 'details' => $e->getMessage()]);
}
