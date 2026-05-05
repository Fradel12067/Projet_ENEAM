<?php
require 'config.php';

$erreur = "";
$succes = "";

// =============================================
// CONNEXION
// =============================================
if (isset($_POST['connecter'])) {
    $login = trim($_POST['login']);
    $mdp   = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($mdp, $user['mot_de_passe'])) {
        $_SESSION['user'] = $user;
        header("Location: accueil.php");
        exit();
    } else {
        $erreur = "❌ Login ou mot de passe incorrect. Veuillez vous inscrire si vous n'avez pas de compte.";
    }
}

// =============================================
// INSCRIPTION
// =============================================
if (isset($_POST['inscrire'])) {
    $nom    = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $login  = trim($_POST['login']);
    $mdp    = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

    // Vérifier si le login existe déjà
    $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE login = ?");
    $check->execute([$login]);

    if ($check->fetch()) {
        $erreur = "❌ Ce login existe déjà. Choisissez un autre.";
    } else {
        $insert = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, mot_de_passe) VALUES (?, ?, ?, ?)");
        $insert->execute([$nom, $prenom, $login, $mdp]);
        $succes = "✅ Compte créé avec succès ! Vous pouvez vous connecter.";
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
            background: linear-gradient(135deg, #1a237e, #0d47a1);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            width: 420px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            color: #1a237e;
            font-size: 28px;
            font-weight: bold;
        }

        .logo p {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }

        .tabs {
            display: flex;
            margin-bottom: 25px;
            border-bottom: 2px solid #e0e0e0;
        }

        .tab {
            flex: 1;
            text-align: center;
            padding: 10px;
            cursor: pointer;
            font-weight: bold;
            color: #999;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            transition: all 0.3s;
        }

        .tab.active {
            color: #1a237e;
            border-bottom: 3px solid #1a237e;
        }

        .form-section { display: none; }
        .form-section.active { display: block; }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #444;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s;
            outline: none;
        }

        input:focus { border-color: #1a237e; }

        .btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-primary {
            background: #1a237e;
            color: white;
        }

        .btn-primary:hover { background: #0d47a1; }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            text-align: center;
        }

        .erreur { background: #ffebee; color: #c62828; }
        .succes { background: #e8f5e9; color: #2e7d32; }

        .uac-bar {
            display: flex;
            justify-content: space-between;
            background: #1a237e;
            color: white;
            padding: 8px 15px;
            border-radius: 8px 8px 0 0;
            font-size: 13px;
            font-weight: bold;
            margin: -40px -40px 30px -40px;
            border-radius: 12px 12px 0 0;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="uac-bar">
        <span>UAC</span>
        <span>Bienvenue dans ma plateforme</span>
        <span>ENEAM</span>
    </div>

    <div class="logo">
        <h1>🎓 Plateforme ENEAM</h1>
        <p>Gestion académique</p>
    </div>

    <?php if ($erreur): ?>
        <div class="message erreur"><?= $erreur ?></div>
    <?php endif; ?>
    <?php if ($succes): ?>
        <div class="message succes"><?= $succes ?></div>
    <?php endif; ?>

    <!-- TABS -->
    <div class="tabs">
        <div class="tab active" onclick="showTab('connexion')">Se connecter</div>
        <div class="tab" onclick="showTab('inscription')">S'inscrire</div>
    </div>

    <!-- FORMULAIRE CONNEXION -->
    <div class="form-section active" id="connexion">
        <form method="POST">
            <div class="form-group">
                <label>Login</label>
                <input type="text" name="login" placeholder="Votre login" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" placeholder="Votre mot de passe" required>
            </div>
            <button type="submit" name="connecter" class="btn btn-primary">Se connecter</button>
        </form>
    </div>

    <!-- FORMULAIRE INSCRIPTION -->
    <div class="form-section" id="inscription">
        <form method="POST">
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" placeholder="Votre nom" required>
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" placeholder="Votre prénom" required>
            </div>
            <div class="form-group">
                <label>Login</label>
                <input type="text" name="login" placeholder="Choisissez un login" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" placeholder="Choisissez un mot de passe" required>
            </div>
            <button type="submit" name="inscrire" class="btn btn-primary">S'inscrire</button>
        </form>
    </div>
</div>

<script>
function showTab(tab) {
    document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById(tab).classList.add('active');
    event.target.classList.add('active');
}
</script>
</body>
</html>