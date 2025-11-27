<?php
session_start();
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'professor'){
    header("Location: login.php");
    exit;
}

require 'db_connect.php';

$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

// Récupérer les étudiants du cours
$stmt = $pdo->prepare("
    SELECT u.id, u.first_name, u.last_name
    FROM users u
    JOIN course_students cs ON u.id = cs.student_id
    WHERE cs.course_id = ?
");
$stmt->execute([$course_id]);
$students = $stmt->fetchAll();

// Choisir la session du jour ou créer une nouvelle
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT * FROM attendance_sessions WHERE course_id=? AND session_date=? LIMIT 1");
$stmt->execute([$course_id, $today]);
$session = $stmt->fetch();

if(!$session){
    // Créer une nouvelle session
    $stmt = $pdo->prepare("INSERT INTO attendance_sessions (course_id, session_date, status) VALUES (?, ?, 'open')");
    $stmt->execute([$course_id, $today]);
    $session_id = $pdo->lastInsertId();
} else {
    $session_id = $session['id'];
}

// Traitement du formulaire
if(isset($_POST['submit_attendance'])){
    if(isset($_POST['attendance']) && is_array($_POST['attendance'])){
        foreach($_POST['attendance'] as $student_id => $status){
            $stmt = $pdo->prepare("
                INSERT INTO attendance_records (student_id, session_id, status)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE status=VALUES(status)
            ");
            $stmt->execute([$student_id, $session_id, $status]);
        }
        $message = "Attendance updated successfully!";
    } else {
        $message = "No attendance submitted!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="../frontend/style.css">
</head>
<body>
<div class="navbar">
    <a href="professor_home.php">Home</a>
    <a href="session_page.php?course_id=<?= $course_id ?>">Sessions</a>
    <a href="attendance_summary.php?course_id=<?= $course_id ?>">Attendance Summary</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Mark Attendance - <?= $today ?></h2>

    <?php if(isset($message)) echo "<p id='formMsg'>$message</p>"; ?>

    <form method="POST">
        <table>
            <tr>
                <th>Student</th>
                <th>Present</th>
                <th>Absent</th>
                <th>Late</th>
            </tr>
            <?php foreach($students as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></td>
                <td><input type="radio" name="attendance[<?= $s['id'] ?>]" value="present"></td>
                <td><input type="radio" name="attendance[<?= $s['id'] ?>]" value="absent"></td>
                <td><input type="radio" name="attendance[<?= $s['id'] ?>]" value="late"></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <button type="submit" name="submit_attendance" class="action-btn">Submit Attendance</button>
    </form>
</div>
</body>
</html>
