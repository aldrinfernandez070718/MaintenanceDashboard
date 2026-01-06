<?php
//add_user.php
include 'connect.php';
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
if ($_SESSION['user']['role'] !== 'Admin') {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 20px auto; padding: 20px; background: #f4f4f4; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; margin-bottom: 5px; }
        .form-input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        .btn { padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px; }
        .btn-primary { background: #28a745; color: white; }
        .btn-primary:hover { background: #218838; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-secondary:hover { background: #5a6268; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <h2>Add New User</h2>
    <form method="POST" action="add_user.php">
        <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" class="form-input" name="name" required>
        </div>
        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" class="form-input" name="password" required>
        </div>
        <div class="form-group">
            <label class="form-label">Role</label>
            <select class="form-input" name="role" required>
                <option value="Admin">Admin</option>
                <option value="User">User</option>
                <option value="Mechanic">Mechanic</option>
            </select>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Add User</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $pdo = getDb();
            $name = $_POST['name'];
            $password = $_POST['password']; 
            $role = $_POST['role'];
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM Users WHERE name = ?");
            $stmt->execute([$name]);
            if ($stmt->fetchColumn() > 0) {
                echo '<div class="alert alert-danger">Error: Username already exists</div>';
                exit;
            }
            $stmt = $pdo->prepare("INSERT INTO Users (name, password, role) VALUES (?, ?, ?)");
            $stmt->execute([$name, $password, $role]);
            echo '<div class="alert alert-success">User added successfully! <a href="index.php">Back to Dashboard</a></div>';
        } catch (Exception $e) {
            file_put_contents('error.log', date('Y-m-d H:i:s') . " - Add user error: " . $e->getMessage() . "\n", FILE_APPEND);
            echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    }
    ?>
</body>
</html>