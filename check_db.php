<?php
//check_db.php
include 'connect.php';
try {
    $pdo = getDb();
    echo "<h2>Users Table</h2>";
    $stmt = $pdo->query("SELECT * FROM Users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($users as $user) {
        echo "ID: {$user['id']}, Name: {$user['name']}, Password: {$user['password']}, Role: {$user['role']}<br>";
    }
    echo "<h2>Jobs Table</h2>";
    $stmt = $pdo->query("SELECT * FROM Jobs");
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($jobs)) {
        echo "No jobs found";
    } else {
        foreach ($jobs as $job) {
            echo "ID: {$job['id']}, Created: {$job['created_at']}, Start: {$job['start_datetime']}, Plate: {$job['plate']}, Problem: {$job['problem']}, Status: {$job['status']}, Days: {$job['allotted_days']}, Planned: {$job['planned_finish_date']}, Actual: {$job['actual_finish_date']}, Ops: {$job['ops_section']}, Purchasing: {$job['purchasing_section']}, Remarks: {$job['remarks']}, Updated By: {$job['last_updated_by']}<br>";
        }
    }
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Check DB error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo "Error: " . $e->getMessage();
}
?>