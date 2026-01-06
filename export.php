<?php
//export.php
include 'connect.php';
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
try {
    $pdo = getDb();
    $stmt = $pdo->query("SELECT * FROM Jobs");
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="jobs_export_' . date('Ymd_His') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['id', 'created_at', 'start_datetime', 'plate', 'problem', 'status', 'allotted_days', 'planned_finish_date', 'actual_finish_date', 'ops_section', 'purchasing_section', 'remarks', 'last_updated_by']);
    foreach ($jobs as $job) {
        fputcsv($output, $job);
    }
    fclose($output);
    exit;
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Export error: " . $e->getMessage() . "\n", FILE_APPEND);
    header('Location: index.php?error=' . urlencode($e->getMessage()));
    exit;
}
?>