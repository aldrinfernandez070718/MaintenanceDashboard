<?php
// test_job.php
include 'connect.php';
try {
    $pdo = getDb();
    $stmt = $pdo->prepare("INSERT INTO Jobs (created_at, start_datetime, plate, problem, status, allotted_days, planned_finish_date, last_updated_by) 
                           VALUES (Now(), ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        '2025-08-23 19:57:00', // start_datetime
        'TEST-123',            // plate
        'Test issue',          // problem
        'Pending',             // status
        3,                     // allotted_days
        '2025-08-26',          // planned_finish_date
        'admin'                // last_updated_by
    ]);
    echo "Job added!";
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Test job error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo "Error: " . $e->getMessage();
}
?>