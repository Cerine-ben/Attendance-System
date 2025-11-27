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
    <title>Manage Students</title>
    <link rel="stylesheet" href="../frontend/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        <h2>Manage Students</h2>

        <!-- Add Student Button -->
        <a href="add-student.php" class="action-btn add">Add New Student</a>

        <!-- Students Table -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM users WHERE role='student'");
                while($row = $stmt->fetch()){
                    echo "<tr>";
                    echo "<td>{$row['id']}</td>";
                    echo "<td>{$row['username']}</td>";
                    echo "<td>{$row['first_name']} {$row['last_name']}</td>";
                    echo "<td>{$row['email']}</td>";
                    echo "<td>
                            <a href='update_student.php?id={$row['id']}' class='action-btn edit'>Edit</a>
                            <a href='delete_student.php?id={$row['id']}' class='action-btn delete' onclick=\"return confirm('Are you sure?');\">Delete</a>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
