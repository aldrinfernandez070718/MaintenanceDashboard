<?php
//setup_db.php
include 'connect.php';
try {
    $pdo = getDb();
    // Drop existing tables to start fresh
    $pdo->exec("DROP TABLE IF EXISTS Jobs");
    $pdo->exec("DROP TABLE IF EXISTS Users");
    // Create Users table
    $pdo->exec("CREATE TABLE Users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        role TEXT NOT NULL
    )");
    // table with all required columns
    $pdo->exec("CREATE TABLE Jobs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP,
        start_datetime TEXT,
        plate TEXT,
        problem TEXT,
        status TEXT,
        allotted_days INTEGER,
        planned_finish_date TEXT,
        actual_finish_date TEXT,
        ops_section TEXT,
        purchasing_section TEXT,
        remarks TEXT,
        last_updated_by TEXT
    )");
    // Insert admin user
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO Users (name, password, role) VALUES (?, ?, ?)");
    $stmt->execute(['admin', 'admin', 'Admin']);
    echo "Database and tables created successfully! Admin user added.";
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Setup error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo "Error: " . $e->getMessage();
}
?>