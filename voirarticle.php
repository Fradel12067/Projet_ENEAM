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
// AJOUTER UN ARTICLE
// =============================================
if (isset($_POST['ajouter'])) {
    $code        = trim($_POST['code_article']);
    $designation = trim($_POST['designation']);
    $prix        = trim($_POST['prix']);
    $categorie   = trim($_POST['categorie']);

    $check = $pdo->prepare("SELECT id FROM articles WHERE code_article = ?");
    $check->execute([$code]);

    if ($check->fetch()) {
        $erreur = "❌ Ce code article existe déjà.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO articles (code_article, designation, prix, categorie) VALUES (?, ?, ?, ?)");
        $stmt->execute([$code, $designation, $prix, $categorie]);
        $succes = "✅ Article ajouté avec succès !";
    }
}

// Récupérer tous les articles
$articles = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste Articles - ENEAM</title>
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

        .form-group input,
        .form-group select {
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

        thead th { padding: 12px 15px; text-align: left; }

        tbody tr:nth-child(even) { background: #f5f7ff; }
        tbody tr:hover { background: #e8eaf6; }

        tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            color: #333;
        }

        .prix { font-weight: bold; color: #2e7d32; }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #e3f2fd;
            color: #1565c0;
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
    <span class="centre">📦 Liste des Articles</span>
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
        <h3>➕ Ajouter un article</h3>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Code Article</label>
                    <input type="text" name="code_article" placeholder="Ex: ART001" required>
                </div>
                <div class="form-group">
                    <label>Désignation</label>
                    <input type="text" name="designation" placeholder="Nom de l'article" required>
                </div>
                <div class="form-group">
                    <label>Prix (FCFA)</label>
                    <input type="number" name="prix" placeholder="Ex: 5000" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Catégorie</label>
                    <input type="text" name="categorie" placeholder="Ex: Informatique" required>
                </div>
            </div>
            <button type="submit" name="ajouter" class="btn btn-primary">✅ Enregistrer</button>
        </form>
    </div>

    <!-- TABLEAU -->
    <div class="tableau-container">
        <h3>📋 Tous les articles (<?= count($articles) ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Code Article</th>
                    <th>Désignation</th>
                    <th>Prix</th>
                    <th>Catégorie</th>
                    <th>Date ajout</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($articles)): ?>
                    <tr><td colspan="6" style="text-align:center; color:#999; padding:30px;">Aucun article trouvé</td></tr>
                <?php else: ?>
                    <?php foreach ($articles as $i => $a): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= htmlspecialchars($a['code_article']) ?></strong></td>
                        <td><?= htmlspecialchars($a['designation']) ?></td>
                        <td class="prix"><?= number_format($a['prix'], 0, ',', ' ') ?> FCFA</td>
                        <td><span class="badge"><?= htmlspecialchars($a['categorie']) ?></span></td>
                        <td><?= date('d/m/Y', strtotime($a['created_at'])) ?></td>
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