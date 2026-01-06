<?php
//save_job.php
header('Content-Type: application/json; charset=utf-8');
include 'connect.php';
session_start();

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}
$userRole = $_SESSION['user']['role'];
$input = json_decode(file_get_contents('php://input'), true);
$jobId = $input['id'] ?? null;
$fields = [];
$values = [];
$lastUpdatedBy = $_SESSION['user']['name'];

if ($userRole === 'Admin') {
    $fields = [
        'start_datetime' => $input['start_datetime'] ?? null,
        'plate' => $input['plate'] ?? null,
        'problem' => $input['problem'] ?? null,
        'status' => $input['status'] ?? null,
        'allotted_days' => $input['allotted_days'] ?? null,
        'planned_finish_date' => $input['planned_finish_date'] ?? null,
        'actual_finish_date' => $input['actual_finish_date'] ?? null,
        'ops_section' => $input['ops_section'] ?? null,
        'purchasing_section' => $input['purchasing_section'] ?? null,
        'remarks' => $input['remarks'] ?? null,
        'last_updated_by' => $lastUpdatedBy
    ];
} elseif ($userRole === 'Mechanic') {
    $fields = [
        'problem' => $input['problem'] ?? null,
        'status' => $input['status'] ?? null,
        'last_updated_by' => $lastUpdatedBy
    ];
} elseif ($userRole === 'User') {
    $fields = [
        'ops_section' => $input['ops_section'] ?? null,
        'purchasing_section' => $input['purchasing_section'] ?? null,
        'remarks' => $input['remarks'] ?? null,
        'last_updated_by' => $lastUpdatedBy
    ];
}

try {
    $pdo = getDb();
    if ($jobId) {
       
        $set = [];
        foreach ($fields as $key => $value) {
            $set[] = "$key = ?";
            $values[] = $value;
        }
        $values[] = $jobId;
        $sql = "UPDATE Jobs SET " . implode(', ', $set) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
        echo json_encode(['success' => true]);
    } else {
        // Insert new job
        $columns = implode(', ', array_keys($fields));
        $placeholders = implode(', ', array_fill(0, count($fields), '?'));
        $sql = "INSERT INTO Jobs ($columns) VALUES ($placeholders)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array_values($fields));
        echo json_encode(['success' => true]);
    }
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Save job error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>