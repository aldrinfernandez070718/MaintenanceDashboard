<?php
// get_jobs.php
header('Content-Type: application/json');
include 'connect.php';
session_start();

if (!isset($_SESSION['user'])) {
    echo json_encode([]);
    exit;
}

try {
    $pdo = getDb();
    
    // SQLite: Use strftime for date extraction
    $sql = "SELECT *, start_datetime FROM Jobs";
    $params = [];
    
    if (isset($_GET['date']) && !empty($_GET['date'])) {
        $date = $_GET['date'];
        $sql .= " WHERE strftime('%Y-%m-%d', start_datetime) = ?";
        $params[] = $date;
    }
    
    $sql .= " ORDER BY start_datetime DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($jobs);
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Get jobs error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode([]);
}
?>