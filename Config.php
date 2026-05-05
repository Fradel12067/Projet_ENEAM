<?php
// =============================================
// ÉTAPE 2 : config.php
// Connexion à la base de données
// =============================================

session_start();

$host     = "localhost";
$dbname   = "gestion_eneam";
$user     = "root";
$password = ""; // Laisse vide si tu n'as pas mis de mot de passe MySQL sur XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Erreur de connexion : " . $e->getMessage());
}
?>