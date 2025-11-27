<?php
session_start();
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'professor'){
    header("Location: login.php");
    exit;
}
require 'db_connect.php';

$professor_id = $_SESSION['id_user'];
$stmt = $pdo->prepare("SELECT * FROM courses WHERE professor_id = ?");
$stmt->execute([$professor_id]);
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Professor Home</title>
    <link rel="stylesheet" href="../frontend/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }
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
            padding: 0 15px;
        }
        .course-card {
            background: white;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        .course-card h3 {
            color: #1565c0;
            margin: 0 0 10px 0;
        }

        /* ===== BOUTONS ===== */
        .action-btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px 2px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            color: white;
            background-color: #1565c0; /* bleu par défaut */
        }

        .action-btn:hover {
            background-color: #1e88e5;
        }

        /* Couleurs spécifiques selon le type de bouton */
        .action-btn.add { background-color: #4CAF50; }
        .action-btn.add:hover { background-color: #45a049; }

        .action-btn.edit { background-color: #2196F3; }
        .action-btn.edit:hover { background-color: #1976D2; }

        .action-btn.delete { background-color: #f44336; }
        .action-btn.delete:hover { background-color: #d32f2f; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="professor_home.php">Home</a>
        <a href="session_page.php">Sessions</a>
        <a href="attendance_summary.php">Attendance Summary</a>
        <a href="logout.php" style="float:right;">Logout</a>
    </div>

    <div class="container">
        <h2>Welcome, Professor <?= htmlspecialchars($_SESSION['first_name']); ?>!</h2>
        <p>Select a course below to manage attendance.</p>

        <?php foreach($courses as $course): ?>
            <div class="course-card">
                <h3><?= htmlspecialchars($course['course_name']); ?></h3>
                <p>Group: <?= htmlspecialchars($course['group_name']); ?></p>
                <a class="action-btn" href="session_page.php?course_id=<?= $course['id']; ?>">Open Sessions</a>
                <a class="action-btn edit" href="attendance_summary.php?course_id=<?= $course['id']; ?>">View Attendance Summary</a>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
