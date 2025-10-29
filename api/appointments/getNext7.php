// di nagamit 
<?php
require_once __DIR__ . '/../../includes/db.php'; 

header('Content-Type: application/json');

try {
    $sql = "
        SELECT 
            a.id,
            a.date,
            a.time,
            a.reason,
            p.name AS pet_name,
            CONCAT(u.firstName, ' ', u.lastName) AS owner_name
        FROM appointments a
        JOIN pets p ON a.pet_id = p.id
        JOIN users u ON p.user_id = u.id
        WHERE a.date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        ORDER BY a.date ASC, a.time ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($appointments);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch appointments', 'details' => $e->getMessage()]);
}
