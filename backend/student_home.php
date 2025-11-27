<?php
session_start();
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'student'){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Home</title>
    <link rel="stylesheet" href="../frontend/style.css">
    <style>
        .navbar {
            background: #1565c0;
            padding: 12px;
            text-align: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 12px;
            font-weight: bold;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
        }
        .action-btn {
            display: inline-block;
            padding: 6px 12px;
            background: #1565c0;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }
        .action-btn:hover {
            background: #1e88e5;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="student_home.php">Home</a>
        <a href="student_attendance.php">My Attendance</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['first_name']); ?>!</h2>
        <p>View your attendance records or submit justifications.</p>
    </div>
</body>
</html>
