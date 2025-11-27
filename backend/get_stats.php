<?php
session_start();
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}
require 'db_connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Statistics</title>
    <link rel="stylesheet" href="../frontend/style.css">
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <a href="admin_home.php">Home</a>
        <a href="list_students.php">Manage Students</a>
        <a href="get_stats.php">Statistics</a>
        <a href="import_export.php">Import/Export CSV</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>Attendance Statistics</h2>

        <?php
        // Fetch attendance counts per student
        $stmt = $pdo->query("
            SELECT u.first_name, u.last_name, 
            SUM(CASE WHEN ar.status='present' THEN 1 ELSE 0 END) AS present_count,
            SUM(CASE WHEN ar.status='absent' THEN 1 ELSE 0 END) AS absent_count
            FROM users u
            LEFT JOIN attendance_records ar ON u.id = ar.student_id
            WHERE u.role='student'
            GROUP BY u.id
        ");

        $data = [];
        while($row = $stmt->fetch()){
            $data[] = [$row['first_name'] . ' ' . $row['last_name'], (int)$row['present_count'], (int)$row['absent_count']];
        }
        ?>

        <!-- Chart container -->
        <div id="chart_div" style="width: 90%; height: 500px; margin: auto;"></div>

        <script type="text/javascript">
            google.charts.load('current', {'packages':['corechart']});
            google.charts.setOnLoadCallback(drawChart);

            function drawChart() {
                var data = new google.visualization.DataTable();
                data.addColumn('string', 'Student');
                data.addColumn('number', 'Present');
                data.addColumn('number', 'Absent');

                data.addRows([
                    <?php
                    foreach($data as $d){
                        echo "['{$d[0]}', {$d[1]}, {$d[2]}],";
                    }
                    ?>
                ]);

                var options = {
                    title: 'Student Attendance',
                    hAxis: {title: 'Student'},
                    vAxis: {title: 'Number of Sessions'},
                    bars: 'vertical',
                    isStacked: true
                };

                var chart = new google.visualization.ColumnChart(document.getElementById('chart_div'));
                chart.draw(data, options);
            }
        </script>
    </div>
</body>
</html>
