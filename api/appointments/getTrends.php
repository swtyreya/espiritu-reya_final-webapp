<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

try {
  //  Get raw counts per month from the database
  $stmt = $pdo->query("
    SELECT 
      DATE_FORMAT(appointment_date, '%Y-%m') AS ym,
      COUNT(*) AS count
    FROM appointments
    WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY ym
    ORDER BY ym
  ");
  $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // ['2025-05' => 10, '2025-06' => 8, ...]

  //  Generate all 6 months including missing ones
  $months = [];
  $counts = [];
  for ($i = 5; $i >= 0; $i--) {
    $date = date('Y-m', strtotime("-$i month"));
    $months[] = date('M Y', strtotime($date)); // e.g. "May 2025"
    $counts[] = isset($rows[$date]) ? (int)$rows[$date] : 0;
  }

  //  Return consistent format
  echo json_encode([
  'labels' => array_values($months),
  'counts' => array_map('intval', $counts)
  ], JSON_NUMERIC_CHECK);


} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Failed to fetch appointment trends', 'details' => $e->getMessage()]);
}
?>
