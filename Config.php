<?php
// =============================================
// ÉTAPE 2 : config.php
// Connexion à la base de données
// =============================================

session_start();

$host     = "sql210.infinityfree.com";
$dbname   = "if0_42103846_gestion_eneam";
$user     = "if0_42103846";
$password = "l1A1rJD1Dwb"; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Erreur de connexion : " . $e->getMessage());
}
?>
