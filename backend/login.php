<?php
session_start();
require 'db_connect.php';

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);

    if($stmt->rowCount() > 0){
        $user = $stmt->fetch();
        if($password === $user['password']){  // simple check for project

            // STORE IN SESSION
            $_SESSION['id_user'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['email'] = $user['email'];

            // REDIRECT BY ROLE
            if($user['role'] === 'admin') header("Location: admin_home.php");
            elseif($user['role'] === 'professor') header("Location: professor_home.php");
            else header("Location: student_home.php");
            exit;

        } else {
            $error = "Incorrect username or password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Attendance System</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            display: flex;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }

        .intro {
            flex: 1;
            background: #f5f5f5;
            padding: 40px;
        }

        .intro h1 {
            color: #333;
            margin-bottom: 20px;
        }

        .intro p {
            color: #555;
            line-height: 1.6;
        }

        .login-form {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            color: #1565c0;
            margin-bottom: 25px;
            text-align: center;
        }

        .login-form input {
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            width: 100%;
            font-size: 16px;
        }

        .login-btn {
            padding: 12px;
            border: none;
            background: linear-gradient(135deg, #1e88e5, #1565c0);
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #42a5f5, #1976d2);
        }

        .error-box {
            color: white;
            background: #d9534f;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 14px;
            text-align: center;
        }

        @media(max-width: 768px){
            .container {
                flex-direction: column;
            }
            .intro, .login-form {
                padding: 20px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="intro">
        <h1>Welcome to the Attendance Management System</h1>
        <p>
            This project allows for easy and fast student attendance tracking.
            Teachers can mark attendance, students can view their attendance history,
            and administrators can generate detailed reports.
        </p>
    </div>

    <div class="login-form">
        <h2>Login</h2>

        <?php if(!empty($error)): ?>
            <div class="error-box"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Enter username" required>
            <input type="password" name="password" placeholder="Enter password" required>
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>
</div>

</body>
</html>
