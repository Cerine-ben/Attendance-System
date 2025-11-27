<?php
session_start();
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'professor'){
    header("Location: login.php");
    exit;
}

require 'db_connect.php';

// Récupérer l'ID du cours depuis GET
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

// Récupérer les étudiants inscrits au cours
$stmt = $pdo->prepare("
    SELECT u.id, u.first_name, u.last_name
    FROM users u
    JOIN course_students cs ON u.id = cs.student_id
    WHERE cs.course_id = ?
");
$stmt->execute([$course_id]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculer le résumé de présence pour chaque étudiant
$summary = [];
foreach($students as $s){
    $stmt = $pdo->prepare("
        SELECT 
            SUM(ar.status='present') AS present_count,
            SUM(ar.status='absent') AS absent_count,
            SUM(ar.status='late') AS late_count
        FROM attendance_records ar
        JOIN attendance_sessions s ON ar.session_id = s.id
        WHERE ar.student_id=? AND s.course_id=?
    ");
    $stmt->execute([$s['id'], $course_id]);
    $summary[$s['id']] = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Attendance Summary</title>
    <link rel="stylesheet" href="../frontend/style.css">
    <style>
        .navbar { background: #1565c0; padding: 12px; text-align: center; }
        .navbar a { color: white; text-decoration: none; margin: 0 12px; font-weight: bold; }
        .navbar a:hover { text-decoration: underline; }
        .container { max-width: 900px; margin: 40px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        h2 { text-align: center; color: #1565c0; }
    </style>
</head>
<body>
<div class="navbar">
    <a href="professor_home.php">Home</a>
    <a href="session_page.php?course_id=<?= $course_id ?>">Sessions</a>
    <a href="attendance_summary.php?course_id=<?= $course_id ?>">Attendance Summary</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Attendance Summary for Course ID <?= $course_id ?></h2>

    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Present</th>
                <th>Absent</th>
                <th>Late</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($students as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></td>
                <td><?= $summary[$s['id']]['present_count'] ?? 0 ?></td>
                <td><?= $summary[$s['id']]['absent_count'] ?? 0 ?></td>
                <td><?= $summary[$s['id']]['late_count'] ?? 0 ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
