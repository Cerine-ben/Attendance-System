<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'student'){
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['id_user'];
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

// Récupérer le nom du cours
$stmt = $pdo->prepare("SELECT course_name FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$course){
    die("Invalid course ID.");
}

// Traitement du formulaire de justificatif
if(isset($_POST['submit_justification']) && isset($_FILES['justification_file'])){
    $record_id = intval($_POST['record_id']);
    $file = $_FILES['justification_file'];

    if($file['error'] === 0){
        $upload_dir = '../uploads/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $file_path = $upload_dir . basename($file['name']);
        move_uploaded_file($file['tmp_name'], $file_path);

        // Mettre à jour la table attendance_records
        $stmt = $pdo->prepare("UPDATE attendance_records SET justification_file = ? WHERE id = ? AND student_id = ?");
        $stmt->execute([$file_path, $record_id, $student_id]);
        $message = "Justification uploaded successfully!";
    } else {
        $message = "Error uploading file.";
    }
}

// Récupérer les enregistrements de présence pour ce cours et cet étudiant
$stmt = $pdo->prepare("
    SELECT ar.id, ar.status, ar.justification_file, s.session_date
    FROM attendance_records ar
    JOIN attendance_sessions s ON ar.session_id = s.id
    WHERE ar.student_id = ? AND s.course_id = ?
    ORDER BY s.session_date DESC
");
$stmt->execute([$student_id, $course_id]);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Attendance - <?= htmlspecialchars($course['course_name']) ?></title>
    <link rel="stylesheet" href="../frontend/style.css">
    <style>
        .navbar { background: #1565c0; padding: 12px; text-align: center; }
        .navbar a { color: white; text-decoration: none; margin: 0 12px; font-weight: bold; }
        .navbar a:hover { text-decoration: underline; }
        .container { max-width: 900px; margin: 40px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px 12px; border: 1px solid #ccc; text-align: left; }
        .action-btn { display: inline-block; padding: 6px 12px; background: #1565c0; color: white; border-radius: 6px; text-decoration: none; font-weight: bold; }
        .action-btn:hover { background: #1e88e5; }
        input[type="file"] { margin-top: 5px; }
    </style>
</head>
<body>
<div class="navbar">
    <a href="student_home.php">Home</a>
    <a href="student_attendance.php">Attendance</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Attendance - <?= htmlspecialchars($course['course_name']) ?></h2>

    <?php if(isset($message)): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if(count($records) == 0): ?>
        <p>No attendance records found for this course.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Date</th>
                <th>Status</th>
                <th>Justification</th>
            </tr>
            <?php foreach($records as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['session_date']) ?></td>
                    <td><?= htmlspecialchars(ucfirst($r['status'])) ?></td>
                    <td>
                        <?php if($r['status'] === 'absent'): ?>
                            <?php if($r['justification_file']): ?>
                                <a href="<?= htmlspecialchars($r['justification_file']) ?>" target="_blank">View File</a>
                            <?php else: ?>
                                <form method="POST" enctype="multipart/form-data" style="margin:0;">
                                    <input type="file" name="justification_file" required>
                                    <input type="hidden" name="record_id" value="<?= $r['id'] ?>">
                                    <button type="submit" name="submit_justification" class="action-btn">Upload</button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
