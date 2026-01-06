<?php
//add_job.php
include 'connect.php';
session_start();
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}
$userRole = $_SESSION['user']['role'];
try {
    $pdo = getDb();
    $input = json_decode(file_get_contents('php://input'), true);
    $fields = [];
    $values = [];
    $placeholders = [];
    if ($userRole === 'Admin') {
        $fields = ['start_datetime', 'plate', 'problem', 'status', 'allotted_days', 'planned_finish_date', 'actual_finish_date', 'ops_section', 'purchasing_section', 'remarks', 'last_updated_by'];
        $values = [
            $input['start_datetime'] ?? null,
            $input['plate'] ?? null,
            $input['problem'] ?? null,
            $input['status'] ?? null,
            $input['allotted_days'] ?? null,
            $input['planned_finish_date'] ?? null,
            $input['actual_finish_date'] ?? null,
            $input['ops_section'] ?? null,
            $input['purchasing_section'] ?? null,
            $input['remarks'] ?? null,
            $_SESSION['user']['name']
        ];
        $placeholders = array_fill(0, count($fields), '?');
    } elseif ($userRole === 'Mechanic') {
        $fields = ['problem', 'status', 'last_updated_by'];
        $values = [$input['problem'] ?? null, $input['status'] ?? null, $_SESSION['user']['name']];
        $placeholders = array_fill(0, count($fields), '?');
    } elseif ($userRole === 'User') {
        $fields = ['ops_section', 'purchasing_section', 'remarks', 'last_updated_by'];
        $values = [$input['ops_section'] ?? null, $input['purchasing_section'] ?? null, $input['remarks'] ?? null, $_SESSION['user']['name']];
        $placeholders = array_fill(0, count($fields), '?');
    }
    $sql = "INSERT INTO Jobs (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($values);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Add job error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>