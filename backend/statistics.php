<link rel="stylesheet" href="../frontend/style.css">

<?php
session_start();
require 'db_connect.php';
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

// Exemple : nombre d'étudiants par cours
$stmt = $pdo->query("SELECT c.nom_cours, COUNT(sg.id_student) as nb_students
                     FROM courses c
                     JOIN groups_table g ON c.id_course=g.id_course
                     JOIN students_groups sg ON g.id_group=sg.id_group
                     GROUP BY c.id_course");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Préparer données pour graphique (Chart.js)
$labels = json_encode(array_column($data,'nom_cours'));
$values = json_encode(array_column($data,'nb_students'));
?>

<h2>Statistiques</h2>
<canvas id="chart" width="400" height="200"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= $labels ?>,
        datasets: [{
            label: 'Nombre d\'étudiants par cours',
            data: <?= $values ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.5)'
        }]
    },
});
</script>
