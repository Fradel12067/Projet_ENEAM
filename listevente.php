<?php
require 'config.php';

// Vérifier si connecté
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Récupérer toutes les ventes avec les infos client et commande
$ventes = $pdo->query("
    SELECT v.*, c.code_client, cl.nom, cl.prenom, cl.ville
    FROM ventes v
    JOIN commandes c ON v.code_commande = c.code_commande
    JOIN clients cl ON c.code_client = cl.code_client
    ORDER BY v.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste Ventes - ENEAM</title>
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
        .btn-success { background: #2e7d32; color: white; }
        .btn-success:hover { background: #1b5e20; }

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

        .montant {
            font-weight: bold;
            color: #2e7d32;
        }

        .btn-detail {
            padding: 5px 12px;
            background: #1a237e;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
        }

        .btn-detail:hover { background: #0d47a1; }

        /* MODAL DÉTAIL */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.visible {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 12px;
            padding: 30px;
            width: 700px;
            max-width: 95%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal h3 {
            color: #1a237e;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .modal table thead { background: #0d47a1; }

        .modal-close {
            float: right;
            background: #c62828;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 12px;
            cursor: pointer;
            font-weight: bold;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
            background: #f5f7ff;
            padding: 15px;
            border-radius: 8px;
        }

        .info-grid div { font-size: 14px; color: #444; }
        .info-grid strong { color: #1a237e; }

        .vide {
            text-align: center;
            color: #999;
            padding: 40px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <span>UAC</span>
    <span class="centre">🧾 Liste des Ventes</span>
    <span>ENEAM</span>
</div>

<div class="main">

    <!-- BOUTONS -->
    <div class="actions">
        <a href="effectuervente.php" class="btn btn-success">➕ Ajouter une vente</a>
        <a href="accueil.php" class="btn btn-danger">🚪 Quitter</a>
    </div>

    <!-- TABLEAU -->
    <div class="tableau-container">
        <h3>📋 Toutes les ventes (<?= count($ventes) ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Code Vente</th>
                    <th>Code Commande</th>
                    <th>Client</th>
                    <th>Ville</th>
                    <th>Date Vente</th>
                    <th>Montant Total</th>
                    <th>Détail</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($ventes)): ?>
                    <tr>
                        <td colspan="8" class="vide">
                            Aucune vente enregistrée.<br>
                            <a href="effectuervente.php" style="color:#1a237e;">➕ Effectuer une vente</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($ventes as $i => $v): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= htmlspecialchars($v['code_vente']) ?></strong></td>
                        <td><?= htmlspecialchars($v['code_commande']) ?></td>
                        <td><?= htmlspecialchars($v['prenom'] . ' ' . $v['nom']) ?></td>
                        <td><?= htmlspecialchars($v['ville']) ?></td>
                        <td><?= date('d/m/Y', strtotime($v['date_vente'])) ?></td>
                        <td class="montant"><?= number_format($v['montant_total'], 0, ',', ' ') ?> FCFA</td>
                        <td>
                            <a href="?detail=<?= urlencode($v['code_commande']) ?>" class="btn-detail">👁 Voir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL DÉTAIL COMMANDE -->
<?php if (isset($_GET['detail'])): ?>
<?php
$code_cmd = $_GET['detail'];

// Infos commande + client
$cmd = $pdo->prepare("
    SELECT c.*, cl.nom, cl.prenom, cl.adresse, cl.ville, cl.mail
    FROM commandes c
    JOIN clients cl ON c.code_client = cl.code_client
    WHERE c.code_commande = ?
");
$cmd->execute([$code_cmd]);
$commande = $cmd->fetch(PDO::FETCH_ASSOC);

// Articles de la commande
$lignes = $pdo->prepare("
    SELECT co.*, a.designation, a.categorie
    FROM contenir co
    JOIN articles a ON co.code_article = a.code_article
    WHERE co.code_commande = ?
");
$lignes->execute([$code_cmd]);
$details = $lignes->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="modal-overlay visible" id="modalDetail">
    <div class="modal">
        <button class="modal-close" onclick="fermerModal()">✕ Fermer</button>
        <h3>📋 Détail de la commande : <?= htmlspecialchars($code_cmd) ?></h3>

        <?php if ($commande): ?>
        <div class="info-grid">
            <div><strong>Client :</strong> <?= htmlspecialchars($commande['prenom'] . ' ' . $commande['nom']) ?></div>
            <div><strong>Code client :</strong> <?= htmlspecialchars($commande['code_client']) ?></div>
            <div><strong>Date commande :</strong> <?= date('d/m/Y', strtotime($commande['date_commande'])) ?></div>
            <div><strong>Ville :</strong> <?= htmlspecialchars($commande['ville']) ?></div>
            <div><strong>Adresse :</strong> <?= htmlspecialchars($commande['adresse']) ?></div>
            <div><strong>Email :</strong> <?= htmlspecialchars($commande['mail']) ?></div>
        </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Code Article</th>
                    <th>Désignation</th>
                    <th>Catégorie</th>
                    <th>Qté</th>
                    <th>Prix Unit.</th>
                    <th>Sous-total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($details)): ?>
                    <tr><td colspan="7" style="text-align:center;color:#999;padding:20px;">Aucun article</td></tr>
                <?php else: ?>
                    <?php $total = 0; ?>
                    <?php foreach ($details as $j => $d): ?>
                    <?php $sous_total = $d['quantite'] * $d['prix_unitaire']; $total += $sous_total; ?>
                    <tr>
                        <td><?= $j + 1 ?></td>
                        <td><?= htmlspecialchars($d['code_article']) ?></td>
                        <td><?= htmlspecialchars($d['designation']) ?></td>
                        <td><?= htmlspecialchars($d['categorie']) ?></td>
                        <td><?= $d['quantite'] ?></td>
                        <td><?= number_format($d['prix_unitaire'], 0, ',', ' ') ?> FCFA</td>
                        <td><strong><?= number_format($sous_total, 0, ',', ' ') ?> FCFA</strong></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr style="background:#e8f5e9;">
                        <td colspan="6" style="text-align:right;font-weight:bold;padding:12px 15px;">TOTAL</td>
                        <td style="font-weight:bold;color:#2e7d32;padding:12px 15px;"><?= number_format($total, 0, ',', ' ') ?> FCFA</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<script>
function fermerModal() {
    window.location.href = 'listevente.php';
}
</script>

</body>
</html>