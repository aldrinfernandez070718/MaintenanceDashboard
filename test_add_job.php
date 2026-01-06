<?php
//test_add_job.php
header('Content-Type: application/json; charset=utf-8');
include 'connect.php';
try {
    $pdo = getDb();
    echo json_encode(['success' => true, 'message' => 'Connection works']);
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Test error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>