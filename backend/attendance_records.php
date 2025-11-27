<?php
session_start();
require 'db_connect.php';

// Vérifier si l'utilisateur est admin
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

// Récupérer toutes les justifications soumises
$stmt = $pdo->prepare("
    SELECT ar.id, u.first_name, u.last_name, c.course_name, s.session_date, ar.status, ar.justification_file
    FROM attendance_records ar
    JOIN users u ON ar.student_id = u.id
    JOIN attendance_sessions s ON ar.session_id = s.id
    JOIN courses c ON s.course_id = c.id
    WHERE ar.justification_file IS NOT NULL
    ORDER BY s.session_date DESC
");
$stmt->execute();
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Submitted Justifications</title>
    <link rel="stylesheet" href="../frontend/style.css">
</head>
<body>
<div class="navbar">
    <a href="admin_home.php">Home</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Submitted Justifications</h2>

    <?php if(count($records) == 0): ?>
        <p>No justifications submitted yet.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Date</th>
                <th>Status</th>
                <th>Justification File</th>
            </tr>
            <?php foreach($records as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></td>
                    <td><?= htmlspecialchars($r['course_name']) ?></td>
                    <td><?= htmlspecialchars($r['session_date']) ?></td>
                    <td><?= htmlspecialchars($r['status']) ?></td>
                    <td>
                        <?php if($r['justification_file']): ?>
                            <a href="<?= htmlspecialchars($r['justification_file']) ?>" target="_blank">View File</a>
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
