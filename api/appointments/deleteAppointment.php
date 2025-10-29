<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Accept both ?id= and JSON input
$data = json_decode(file_get_contents('php://input'), true);
$id = $_GET['id'] ?? ($data['id'] ?? null);

if (!$id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing appointment ID']);
    exit;
}

try {
    // Optional: fetch appointment info before deleting (for log details)
    $apptStmt = $pdo->prepare("SELECT id, appointment_date, reason FROM appointments WHERE id = ?");
    $apptStmt->execute([$id]);
    $appt = $apptStmt->fetch(PDO::FETCH_ASSOC);

    // Delete record
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->execute([$id]);

    //  Log deletion
    $actor = ($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? '');
    $role = $_SESSION['user']['role'] ?? 'system';
    $desc = $appt
        ? "Deleted appointment #{$appt['id']} ({$appt['reason']}) scheduled on {$appt['appointment_date']} "
        : "Deleted unknown appointment ID {$id} ";
    log_activity($pdo, $desc);

    echo json_encode(['success' => true, 'message' => 'Appointment deleted successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Delete failed', 'details' => $e->getMessage()]);
}
