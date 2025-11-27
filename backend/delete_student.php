<?php
session_start();
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

require 'db_connect.php';

if(isset($_GET['id'])){
    $student_id = $_GET['id'];

    // Delete the student
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role='student'");
    $stmt->execute([$student_id]);

    // Redirect back to the manage students page
    header("Location: list_students.php");
    exit;
} else {
    // If no ID is provided
    echo "No student ID specified.";
}
