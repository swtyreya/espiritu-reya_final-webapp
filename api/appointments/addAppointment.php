<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';

session_start();

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['pet_id']) || empty($data['appointment_date'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

try {
    // Insert appointment
    $stmt = $pdo->prepare("INSERT INTO appointments (pet_id, appointment_date, reason, status) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $data['pet_id'],
        $data['appointment_date'],
        $data['reason'] ?? 'Check-up',
        $data['status'] ?? 'scheduled'
    ]);

    $newId = $pdo->lastInsertId();

    // Fetch pet name for logging
    $petStmt = $pdo->prepare("SELECT pet_name FROM pets WHERE id = ?");
    $petStmt->execute([$data['pet_id']]);
    $petName = $petStmt->fetchColumn() ?: '(Unknown Pet)';

    // Get actor details
    $actor = ($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? '');
    $role = $_SESSION['user']['role'] ?? 'system';

    // Log action
    $action = "Added new appointment for pet '{$petName}' on {$data['appointment_date']}.";
    log_activity($pdo, $action, 'appointments', $newId);

    echo json_encode(['success' => true, 'id' => $newId]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to add appointment.',
        'details' => $e->getMessage()
    ]);
}
