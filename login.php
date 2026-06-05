<?php
session_start();

// Si déjà connecté, rediriger vers accueil
if (isset($_SESSION['user'])) {
    header("Location: accueil.php");
    exit();
}

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once 'Config.php';

    $email = trim($_POST['email']);
    $mot_de_passe = trim($_POST['mot_de_passe']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND mot_de_passe = ?");
    $stmt->execute([$email, $mot_de_passe]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user'] = $user['nom'];
        header("Location: accueil.php");
        exit();
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - ENEAM</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            color: #1a237e;
            margin-bottom: 25px;
        }
        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #1a237e;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: #283593; }
        .erreur {
            color: red;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Connexion ENEAM</h2>
        <?php if ($erreur): ?>
            <p class="erreur"><?= $erreur ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>
