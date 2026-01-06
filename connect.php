<?php
function getDb() {
    try {
        $pdo = new PDO('sqlite:C:/xampp/htdocs/maintenance.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (Exception $e) {
        file_put_contents('error.log', date('Y-m-d H:i:s') . " - DB connection error: " . $e->getMessage() . "\n", FILE_APPEND);
        throw $e;
    }
}
?>
