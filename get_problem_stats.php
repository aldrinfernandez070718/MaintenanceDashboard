<?php
header('Content-Type: application/json');
include 'connect.php';
session_start();

if (!isset($_SESSION['user'])) { echo json_encode([]); exit; }

$year  = $_GET['year'] ?? date('Y');
$month = $_GET['month'] ?? null;
$week  = $_GET['week'] ?? null;

try {
    $pdo = getDb();
    $sql = "SELECT problem FROM Jobs WHERE 1=1";
    $params = [];

    if ($week) {
        $start = new DateTime();
        $start->setISODate($year, $week, 1);
        $end = clone $start;
        $end->modify('+6 days');
        $sql .= " AND DATE(start_datetime) BETWEEN ? AND ?";
        $params = [$start->format('Y-m-d'), $end->format('Y-m-d')];
    } else {
        $sql .= " AND strftime('%Y', start_datetime) = ? AND strftime('%m', start_datetime) = ?";
        $params = [$year, str_pad($month, 2, '0', STR_PAD_LEFT)];
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $counts = [];
    foreach ($rows as $text) {
        if (!$text) continue;
        $problems = array_map('trim', explode(',', $text));
        foreach ($problems as $p) {
            $p = ucfirst(strtolower(trim($p)));
            if ($p) $counts[$p] = ($counts[$p] ?? 0) + 1;
        }
    }
    arsort($counts);
    echo json_encode($counts);
} catch (Exception $e) {
    echo json_encode([]);
}
?>