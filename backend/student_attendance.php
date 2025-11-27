<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'student'){
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['id_user'];

// Récupérer les cours et groupes de l'étudiant
$stmt = $pdo->prepare("
    SELECT c.id AS course_id, c.course_name, g.group_name
    FROM courses c
    JOIN groups_table g ON g.course_id = c.id
    JOIN students_groups sg ON sg.group_id = g.id
    WHERE sg.student_id = ?
");
$stmt->execute([$student_id]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Attendance</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px 12px;
            border: 1px solid #ccc;
            text-align: left;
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
        <a href="student_attendance.php">Attendance</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>My Courses & Attendance</h2>

        <?php if(count($courses) == 0): ?>
            <p>You are not enrolled in any courses yet.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Course</th>
                    <th>Group</th>
                    <th>View Attendance</th>
                </tr>
                <?php foreach($courses as $course): ?>
                    <tr>
                        <td><?= htmlspecialchars($course['course_name']) ?></td>
                        <td><?= htmlspecialchars($course['group_name']) ?></td>
                        <td>
                            <a class="action-btn" href="view_attendance.php?course_id=<?= $course['course_id'] ?>">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
