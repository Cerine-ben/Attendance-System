<?php
session_start();
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

require 'db_connect.php';

// Check if ID is provided
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    echo "Invalid student ID.";
    exit;
}

$student_id = $_GET['id'];

// Fetch student data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=? AND role='student'");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if(!$student){
    echo "Student not found.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="../frontend/style.css">
</head>
<body>
<div class="navbar">
    <a href="admin_home.php">Home</a>
    <a href="list_students.php">Manage Students</a>
    <a href="get_stats.php">Statistics</a>
    <a href="import_export.php">Import/Export CSV</a>
    <a href="logout.php">Logout</a>
</div>

<h2>Edit Student</h2>

<form action="update_student.php" method="POST" style="width:400px;margin:auto;">
    <input type="hidden" name="id" value="<?= $student['id'] ?>">

    <label>Username</label>
    <input type="text" name="username" value="<?= htmlspecialchars($student['username']) ?>" required>

    <label>Password</label>
    <input type="text" name="password" value="<?= htmlspecialchars($student['password']) ?>" required>

    <label>First Name</label>
    <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required>

    <label>Last Name</label>
    <input type="text" name="last_name" value="<?= htmlspecialchars($student['last_name']) ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>">

    <button type="submit" name="update" class="action-btn">Update Student</button>
</form>
</body>
</html>
