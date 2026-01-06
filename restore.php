<?php
//restore.php
include 'connect.php';
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Restore Database</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 20px auto; padding: 20px; background: #f4f4f4; }
        .btn { padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-primary { background: #28a745; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <h2>Restore Database</h2>
    <p><strong>Warning:</strong> This will overwrite the current database!</p>
    <form method="POST" enctype="multipart/form-data">
        <div>
            <label>Select Backup File (.db):</label>
            <input type="file" name="dbfile" accept=".db" required>
        </div>
        <button type="submit" class="btn btn-primary">Restore</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $backupFile = $_FILES['dbfile']['tmp_name'];
            $dbPath = realpath(__DIR__ . '/maintenance.db');
            if (!$dbPath) {
                throw new Exception('Current database not found');
            }
            if (move_uploaded_file($backupFile, $dbPath)) {
                echo '<div class="alert alert-success">Database restored successfully! <a href="index.php">Done</a></div>';
            } else {
                throw new Exception('Restore failed');
            }
        } catch (Exception $e) {
            file_put_contents('error.log', date('Y-m-d H:i:s') . " - Restore error: " . $e->getMessage() . "\n", FILE_APPEND);
            echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    }
    ?>
</body>
</html>