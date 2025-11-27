<link rel="stylesheet" href="../frontend/style.css">
<?php
require 'config.php';
try {
    $pdo->query("SELECT 1"); // Test de connexion
} catch(PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
