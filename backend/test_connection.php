<link rel="stylesheet" href="../frontend/style.css">

<?php
require_once 'db_connect.php';
if ($pdo) {
    echo "Connection successful!";
} else {
    echo "Connection failed!";
}
?>
