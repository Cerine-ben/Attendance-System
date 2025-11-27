<?php
session_start();
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

require 'db_connect.php';
$msg = "";

// Handle CSV import
if(isset($_POST['import_csv']) && isset($_FILES['csv_file'])){
    $file = $_FILES['csv_file']['tmp_name'];
    if(($handle = fopen($file, "r")) !== FALSE){
        fgetcsv($handle); // skip header
        while(($data = fgetcsv($handle, 1000, ",")) !== FALSE){
            $username = $data[0];
            $password = $data[1]; // For testing; hash in production
            $first_name = $data[2];
            $last_name = $data[3];
            $email = $data[4];

            $stmt = $pdo->prepare("INSERT INTO users (username,password,first_name,last_name,email,role) VALUES (?,?,?,?,?, 'student')");
            $stmt->execute([$username,$password,$first_name,$last_name,$email]);
        }
        fclose($handle);
        $msg = "CSV imported successfully!";
    } else {
        $msg = "Error reading CSV file.";
    }
}

// Handle CSV export
if(isset($_POST['export_csv'])){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="students.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Username','Password','First Name','Last Name','Email']);
    $stmt = $pdo->query("SELECT * FROM users WHERE role='student'");
    while($row = $stmt->fetch()){
        fputcsv($output, [$row['username'],$row['password'],$row['first_name'],$row['last_name'],$row['email']]);
    }
    fclose($output);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Import/Export Students</title>
    <link rel="stylesheet" href="../frontend/style.css">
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
        <h2>Import / Export Students CSV</h2>
        <?php if($msg) echo "<p id='formMsg'>$msg</p>"; ?>

        <!-- Import Form -->
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="csv_file" accept=".csv" required>
            <button type="submit" name="import_csv" class="action-btn">Import CSV</button>
        </form>
        <br>

        <!-- Export Form -->
        <form method="POST">
            <button type="submit" name="export_csv" class="action-btn">Export CSV</button>
        </form>
    </div>
</body>
</html>
