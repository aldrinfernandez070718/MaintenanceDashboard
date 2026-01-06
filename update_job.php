<?php
// update_job.php
include 'connect.php';
$data = json_decode(file_get_contents('php://input'), true);
$pdo = getDb();
try {
    $stmt = $pdo->prepare("UPDATE Jobs SET start_datetime = ?, plate = ?, problem = ?, status = ?, allotted_days = ?, planned_finish_date = ?, actual_finish_date = ?, ops_section = ?, purchasing_section = ?, remarks = ?, last_updated_by = ? WHERE id = ?");
    $stmt->execute([
        $data['start_datetime'],
        $data['plate'],
        $data['problem'],
        $data['status'],
        $data['allotted_days'],
        $data['planned_finish_date'],
        $data['actual_finish_date'],
        $data['ops_section'],
        $data['purchasing_section'],
        $data['remarks'],
        $data['last_updated_by'],
        $data['id']
    ]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>