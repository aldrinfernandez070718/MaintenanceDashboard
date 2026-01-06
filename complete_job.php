<?php
//complete_job.php
include 'connect.php';
session_start();
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Admin', 'Mechanic'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = getDb();
        $input = json_decode(file_get_contents('php://input'), true);
        $jobId = $input['id'] ?? null;
        if (!$jobId) {
            echo json_encode(['success' => false, 'error' => 'No job ID provided']);
            exit;
        }
        $stmt = $pdo->prepare("UPDATE Jobs SET status = 'Completed', actual_finish_date = ?, last_updated_by = ? WHERE id = ?");
        $stmt->execute([date('Y-m-d'), $_SESSION['user']['name'], $jobId]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        file_put_contents('error.log', date('Y-m-d H:i:s') . " - Complete job error: " . $e->getMessage() . "\n", FILE_APPEND);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>