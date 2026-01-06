<?php
//backup.php
include 'connect.php';
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
try {
    $dbPath = realpath(__DIR__ . '/maintenance.db');
    if (!$dbPath) {
        throw new Exception('Database file not found at: ' . __DIR__ . '/maintenance.db');
    }
    $backupPath = __DIR__ . '/backup_maintenance_' . date('Ymd_His') . '.db';
    if (copy($dbPath, $backupPath)) {
        header('Location: index.php?success=' . urlencode('Backup created: ' . basename($backupPath)));
    } else {
        throw new Exception('Backup failed');
    }
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Backup error: " . $e->getMessage() . "\n", FILE_APPEND);
    header('Location: index.php?error=' . urlencode($e->getMessage()));
    exit;
}
?>