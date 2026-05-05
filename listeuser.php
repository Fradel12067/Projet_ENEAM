<?php
require 'config.php';

// Vérifier si connecté
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$succes = "";
$erreur = "";

// =============================================
// AJOUTER UN UTILISATEUR
// =============================================
if (isset($_POST['ajouter'])) {
    $nom    = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $login  = trim($_POST['login']);
    $mdp    = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $role   = $_POST['role'];

    $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE login = ?");
    $check->execute([$login]);

    if ($check->fetch()) {
        $erreur = "❌ Ce login existe déjà.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $login, $mdp, $role]);
        $succes = "✅ Utilisateur ajouté avec succès !";
    }
}

// Récupérer tous les utilisateurs
$users = $pdo->query("SELECT * FROM utilisateurs ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste Utilisateurs - ENEAM</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }

        .navbar {
            background: #1a237e;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
        }

        .navbar span { font-size: 18px; font-weight: bold; }
        .navbar .centre { font-size: 20px; font-weight: bold; }

        .main {
            padding: 30px;
            max-width: 1100px;
            margin: 0 auto;
        }

        /* BOUTONS HAUT */
        .actions {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .btn {
            padding: 10px 22px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary { background: #1a237e; color: white; }
        .btn-primary:hover { background: #0d47a1; }
        .btn-danger { background: #c62828; color: white; }
        .btn-danger:hover { background: #b71c1c; }

        /* FORMULAIRE */
        .formulaire {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            display: none;
        }

        .formulaire.visible { display: block; }

        .formulaire h3 {
            color: #1a237e;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus { border-color: #1a237e; }

        /* TABLEAU */
        .tableau-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .tableau-container h3 {
            color: #1a237e;
            margin-bottom: 20px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead {
            background: #1a237e;
            color: white;
        }

        thead th {
            padding: 12px 15px;
            text-align: left;
        }

        tbody tr:nth-child(even) { background: #f5f7ff; }
        tbody tr:hover { background: #e8eaf6; }

        tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            color: #333;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-admin { background: #fff3e0; color: #e65100; }
        .badge-user  { background: #e8f5e9; color: #2e7d32; }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .succes { background: #e8f5e9; color: #2e7d32; }
        .erreur { background: #ffebee; color: #c62828; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <span>UAC</span>
    <span class="centre">👥 Liste des Utilisateurs</span>
    <span>ENEAM</span>
</div>

<div class="main">

    <?php if ($succes): ?>
        <div class="message succes"><?= $succes ?></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <div class="message erreur"><?= $erreur ?></div>
    <?php endif; ?>

    <!-- BOUTONS -->
    <div class="actions">
        <button class="btn btn-primary" onclick="toggleFormulaire()">➕ Ajouter</button>
        <a href="accueil.php" class="btn btn-danger">🚪 Quitter</a>
    </div>

    <!-- FORMULAIRE AJOUT -->
    <div class="formulaire" id="formulaire">
        <h3>➕ Ajouter un utilisateur</h3>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="nom" placeholder="Nom" required>
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" name="prenom" placeholder="Prénom" required>
                </div>
                <div class="form-group">
                    <label>Login</label>
                    <input type="text" name="login" placeholder="Login" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
                </div>
                <div class="form-group">
                    <label>Rôle</label>
                    <select name="role">
                        <option value="utilisateur">Utilisateur</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="ajouter" class="btn btn-primary">✅ Enregistrer</button>
        </form>
    </div>

    <!-- TABLEAU -->
    <div class="tableau-container">
        <h3>📋 Tous les utilisateurs (<?= count($users) ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Login</th>
                    <th>Rôle</th>
                    <th>Date création</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="6" style="text-align:center; color:#999; padding:30px;">Aucun utilisateur trouvé</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $i => $u): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($u['nom']) ?></td>
                        <td><?= htmlspecialchars($u['prenom']) ?></td>
                        <td><?= htmlspecialchars($u['login']) ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                                <?= htmlspecialchars($u['role']) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($u['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
function toggleFormulaire() {
    const f = document.getElementById('formulaire');
    f.classList.toggle('visible');
}
</script>

</body>
</html>