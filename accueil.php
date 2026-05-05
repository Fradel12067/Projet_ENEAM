<?php
require 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - ENEAM</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }

        /* BARRE DU HAUT */
        .navbar {
            background: #1a237e;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .navbar .gauche { font-size: 18px; font-weight: bold; }
        .navbar .centre { font-size: 20px; font-weight: bold; text-align: center; }
        .navbar .droite { font-size: 18px; font-weight: bold; }

        .navbar .sous-titre {
            font-size: 12px;
            font-weight: normal;
            opacity: 0.8;
            text-align: center;
        }

        /* BARRE UTILISATEUR */
        .user-bar {
            background: #0d47a1;
            color: white;
            padding: 8px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
        }

        .user-bar a {
            color: #ffcc02;
            text-decoration: none;
            font-weight: bold;
            padding: 5px 15px;
            border: 1px solid #ffcc02;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .user-bar a:hover {
            background: #ffcc02;
            color: #1a237e;
        }

        /* CONTENU PRINCIPAL */
        .main {
            padding: 40px 30px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .bienvenue {
            text-align: center;
            margin-bottom: 40px;
        }

        .bienvenue h2 {
            color: #1a237e;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .bienvenue p {
            color: #666;
            font-size: 15px;
        }

        /* GRILLE DES MENUS */
        .grille {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
        }

        .carte {
            background: white;
            border-radius: 12px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            border-top: 4px solid #1a237e;
        }

        .carte:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border-top-color: #ffcc02;
        }

        .carte .icone {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .carte h3 {
            font-size: 16px;
            color: #1a237e;
            font-weight: bold;
        }

        .carte p {
            font-size: 13px;
            color: #999;
            margin-top: 6px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 50px;
            color: #aaa;
            font-size: 13px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="gauche">UAC</div>
    <div>
        <div class="centre">Bienvenue dans ma plateforme</div>
        <div class="sous-titre">Plateforme de gestion académique</div>
    </div>
    <div class="droite">ENEAM</div>
</div>

<!-- BARRE UTILISATEUR -->
<div class="user-bar">
    <span>👤 Connecté : <strong><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></strong></span>
    <a href="logout.php">🚪 Se déconnecter</a>
</div>

<!-- CONTENU -->
<div class="main">
    <div class="bienvenue">
        <h2>🎓 Tableau de bord</h2>
        <p>Choisissez une section pour commencer</p>
    </div>

    <div class="grille">
        <a href="listeuser.php" class="carte">
            <div class="icone">👥</div>
            <h3>Liste Utilisateurs</h3>
            <p>Gérer les utilisateurs</p>
        </a>

        <a href="voirarticle.php" class="carte">
            <div class="icone">📦</div>
            <h3>Liste Articles</h3>
            <p>Gérer les articles</p>
        </a>

        <a href="voirclient.php" class="carte">
            <div class="icone">🧑‍💼</div>
            <h3>Liste Clients</h3>
            <p>Voir les clients</p>
        </a>

        <a href="listevente.php" class="carte">
            <div class="icone">🧾</div>
            <h3>Liste Ventes</h3>
            <p>Gérer les ventes</p>
        </a>

        <a href="effectuervente.php" class="carte">
            <div class="icone">🛒</div>
            <h3>Effectuer une Vente</h3>
            <p>Nouvelle vente</p>
        </a>
    </div>

    <div class="footer">
        &copy; <?= date('Y') ?> Plateforme ENEAM - UAC
    </div>
</div>

</body>
</html>