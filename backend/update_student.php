<?php
session_start();
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

require 'db_connect.php';

// --------------------------
// 1. AFFICHER LE FORMULAIRE
// --------------------------
if(isset($_GET['id'])){
    $id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=? AND role='student'");
    $stmt->execute([$id]);
    $student = $stmt->fetch();

    if(!$student){
        echo "Student not found.";
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="../frontend/style.css">

</head>
<body>

<h2>Edit Student</h2>

<form method="POST" action="update_student.php" style="max-width:400px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">

    <input type="hidden" name="id" value="<?= $student['id'] ?>">

    <label>Username:</label>
    <input type="text" name="username" value="<?= $student['username'] ?>" required><br><br>

    <label>Password:</label>
    <input type="text" name="password" value="<?= $student['password'] ?>" required><br><br>

    <label>First Name:</label>
    <input type="text" name="first_name" value="<?= $student['first_name'] ?>" required><br><br>

    <label>Last Name:</label>
    <input type="text" name="last_name" value="<?= $student['last_name'] ?>" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $student['email'] ?>" required><br><br>

    <button type="submit" name="update" class="action-btn">Update Student</button>

</form>

</body>
</html>

<?php
    exit;
}

// --------------------------
// 2. TRAITER LE FORMULAIRE
// --------------------------
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE users 
        SET username=?, password=?, first_name=?, last_name=?, email=? 
        WHERE id=? AND role='student'");
    $stmt->execute([$username, $password, $first_name, $last_name, $email, $id]);

    header("Location: list_students.php");
    exit;
}

echo "Invalid request.";
?>
