<?php
//auth.php
include 'connect.php';
session_start();

$username = trim($_POST['username']);
$password = trim($_POST['password']);


file_put_contents('debug.log', date('Y-m-d H:i:s') . " - Username: $username, Password: $password\n", FILE_APPEND);

try {
    $pdo = getDb();
    $stmt = $pdo->prepare("SELECT * FROM Users WHERE name = ? AND password = ?");
    $stmt->execute([$username, $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - User found: " . ($user ? print_r($user, true) : 'No user found') . "\n", FILE_APPEND);

    if ($user) {
        $_SESSION['user'] = $user;
        header('Location: index.php');
        exit;
    } else {
        file_put_contents('error.log', date('Y-m-d H:i:s') . " - Invalid credentials for username: $username\n", FILE_APPEND);
        header('Location: login.php?error=invalid');
        exit;
    }
} catch (Exception $e) {
    file_put_contents('error.log', date('Y-m-d H:i:s') . " - Auth error: " . $e->getMessage() . "\n", FILE_APPEND);
    header('Location: login.php?error=' . urlencode($e->getMessage()));
    exit;
}
?>