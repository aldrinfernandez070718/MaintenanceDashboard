<?php
//delete_job.php
header('Content-Type: application/json; charset=utf-8');
include 'connect.php';
session_start();

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Please log in']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'error' => 'Missing job ID']);
    exit;
}

try {
    $pdo = getDb();
    $stmt = $pdo->prepare("DELETE FROM Jobs WHERE id = ?");
    $stmt->execute([$data['id']]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Job not found']);
    }
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Delete job error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>