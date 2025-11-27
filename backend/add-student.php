<?php
session_start();
require 'config.php';

// Vérifier que l'utilisateur est admin
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

$message = "";

// Ajouter étudiant
if(isset($_POST['add'])){
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, first_name, last_name, email) 
                           VALUES (?, ?, 'student', ?, ?, ?)");

    if($stmt->execute([$username, $hashed_password, $first_name, $last_name, $email])){
        $message = "<p class='success-msg'>Student added successfully!</p>";
    } else {
        $message = "<p class='error-msg'>Error adding student!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="../frontend/style.css">
</head>
<body>

<div class="container form-container">
    <h2>Add Student</h2>

    <?= $message ?>

    <form method="post" class="responsive-form">

        <div class="form-group">
            <label>First Name:</label>
            <input type="text" name="first_name" required>
        </div>

        <div class="form-group">
            <label>Last Name:</label>
            <input type="text" name="last_name" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" required>
        </div>

        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="add" class="btn-primary">Add Student</button>
    </form>
</div>

</body>
</html>
