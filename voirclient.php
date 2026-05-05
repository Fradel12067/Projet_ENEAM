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
// AJOUTER UN CLIENT
// =============================================
if (isset($_POST['ajouter'])) {
    $code_client = trim($_POST['code_client']);
    $nom         = trim($_POST['nom']);
    $prenom      = trim($_POST['prenom']);
    $age         = trim($_POST['age']);
    $adresse     = trim($_POST['adresse']);
    $ville       = trim($_POST['ville']);
    $mail        = trim($_POST['mail']);

    $check = $pdo->prepare("SELECT id FROM clients WHERE code_client = ?");
    $check->execute([$code_client]);

    if ($check->fetch()) {
        $erreur = "❌ Ce code client existe déjà.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO clients (code_client, nom, prenom, age, adresse, ville, mail) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$code_client, $nom, $prenom, $age, $adresse, $ville, $mail]);
        $succes = "✅ Client ajouté avec succès !";
    }
}

// Récupérer tous les clients
$clients = $pdo->query("SELECT * FROM clients ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste Clients - ENEAM</title>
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
            max-width: 1200px;
            margin: 0 auto;
        }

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

        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus { border-color: #1a237e; }

        .tableau-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow-x: auto;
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

        thead th { padding: 12px 15px; text-align: left; white-space: nowrap; }

        tbody tr:nth-child(even) { background: #f5f7ff; }
        tbody tr:hover { background: #e8eaf6; }

        tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            color: #333;
        }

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
    <span class="centre">🧑‍💼 Liste des Clients</span>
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
        <button class="btn btn-primary" onclick="toggleFormulaire()">➕ Ajouter un client</button>
        <a href="accueil.php" class="btn btn-danger">🚪 Quitter</a>
    </div>

    <!-- FORMULAIRE AJOUT -->
    <div class="formulaire" id="formulaire">
        <h3>➕ Ajouter un client</h3>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Code Client</label>
                    <input type="text" name="code_client" placeholder="Ex: CLI001" required>
                </div>
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="nom" placeholder="Nom du client" required>
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" name="prenom" placeholder="Prénom du client" required>
                </div>
                <div class="form-group">
                    <label>Âge</label>
                    <input type="number" name="age" placeholder="Ex: 25" min="1" max="120">
                </div>
                <div class="form-group">
                    <label>Adresse</label>
                    <input type="text" name="adresse" placeholder="Adresse">
                </div>
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" name="ville" placeholder="Ville">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="mail" placeholder="email@exemple.com">
                </div>
            </div>
            <button type="submit" name="ajouter" class="btn btn-primary">✅ Enregistrer</button>
        </form>
    </div>

    <!-- TABLEAU -->
    <div class="tableau-container">
        <h3>📋 Tous les clients (<?= count($clients) ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Code Client</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Âge</th>
                    <th>Adresse</th>
                    <th>Ville</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($clients)): ?>
                    <tr><td colspan="8" style="text-align:center; color:#999; padding:30px;">Aucun client trouvé</td></tr>
                <?php else: ?>
                    <?php foreach ($clients as $i => $c): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= htmlspecialchars($c['code_client']) ?></strong></td>
                        <td><?= htmlspecialchars($c['nom']) ?></td>
                        <td><?= htmlspecialchars($c['prenom']) ?></td>
                        <td><?= htmlspecialchars($c['age']) ?></td>
                        <td><?= htmlspecialchars($c['adresse']) ?></td>
                        <td><?= htmlspecialchars($c['ville']) ?></td>
                        <td><?= htmlspecialchars($c['mail']) ?></td>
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