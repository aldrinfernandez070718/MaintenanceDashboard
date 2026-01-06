<?php
//get_job.php
header('Content-Type: application/json');
include 'connect.php';
session_start();
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}
$input = json_decode(file_get_contents('php://input'), true);
$jobId = $input['id'] ?? null;
if (!$jobId) {
    echo json_encode(['success' => false, 'error' => 'No job ID provided']);
    exit;
}
try {
    $pdo = getDb();
    $stmt = $pdo->prepare("SELECT * FROM Jobs WHERE id = ?");
    $stmt->execute([$jobId]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($job) {
        echo json_encode(['success' => true, 'job' => $job]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Job not found']);
    }
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Get job error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>