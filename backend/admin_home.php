<?php
session_start();
if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Home</title>
    <link rel="stylesheet" href="../frontend/style.css">
    <style>
        /* ===== MOBILE-FIRST GENERAL ===== */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7f7f7;
        }

        .navbar {
            display: flex;
            flex-direction: column;
            background: #1565c0;
            padding: 10px;
        }

        .navbar a {
            color: white;
            padding: 10px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            margin-bottom: 5px;
            text-align: center;
        }

        .navbar a:hover {
            background: #1e88e5;
        }

        .container {
            width: 95%;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow-x: auto; /* scroll horizontal si table trop large */
        }

        h2 {
            text-align: center;
            color: #1565c0;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        table th, table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        table th {
            background: #f0f0f0;
            color: #333;
        }

        table tr:nth-child(even) {
            background: #f9f9f9;
        }

        /* =========================
           RESPONSIVE
           ========================= */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
            }
            
            .navbar a {
                font-size: 14px;
            }

            h2 {
                font-size: 20px;
            }

            table th, table td {
                padding: 8px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }

            table {
                min-width: 100%;
            }

            table th, table td {
                padding: 6px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="admin_home.php">Home</a>
        <a href="list_students.php">Manage Students</a>
        <a href="get_stats.php">Statistics</a>
        <a href="import_export.php">Import/Export CSV</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>Welcome, Admin!</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require 'db_connect.php';
                $stmt = $pdo->query("SELECT * FROM users");
                while($row = $stmt->fetch()){
                    echo "<tr>";
                    echo "<td>{$row['id']}</td>";
                    echo "<td>{$row['username']}</td>";
                    echo "<td>{$row['first_name']} {$row['last_name']}</td>";
                    echo "<td>{$row['email']}</td>";
                    echo "<td>{$row['role']}</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
