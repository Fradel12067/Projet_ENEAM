<?php
require 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$succes = "";
$erreur = "";

$clients  = $pdo->query("SELECT * FROM clients ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$articles = $pdo->query("SELECT * FROM articles ORDER BY designation")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['enregistrer'])) {
    $code_client    = $_POST['code_client'];
    $date_commande  = $_POST['date_commande'];
    $codes_articles = $_POST['code_article'] ?? [];
    $quantites      = $_POST['quantite'] ?? [];

    if (empty($code_client)) {
        $erreur = "❌ Veuillez sélectionner un client.";
    } elseif (empty($codes_articles)) {
        $erreur = "❌ Ajoutez au moins un article.";
    } else {
        try {
            $pdo->beginTransaction();

            $code_commande = 'CMD' . date('Ymd') . rand(100, 999);
            $code_vente    = 'VNT' . date('Ymd') . rand(100, 999);
            $montant_total = 0;
            $lignes        = [];

            foreach ($codes_articles as $index => $code_art) {
                if (empty($code_art)) continue;
                $qte = intval($quantites[$index] ?? 1);
                $art = $pdo->prepare("SELECT prix FROM articles WHERE code_article = ?");
                $art->execute([$code_art]);
                $article = $art->fetch(PDO::FETCH_ASSOC);
                if ($article) {
                    $montant_total += $article['prix'] * $qte;
                    $lignes[] = ['code_article' => $code_art, 'quantite' => $qte, 'prix_unitaire' => $article['prix']];
                }
            }

            $pdo->prepare("INSERT INTO commandes (code_commande, date_commande, code_client, montant) VALUES (?, ?, ?, ?)")
                ->execute([$code_commande, $date_commande, $code_client, $montant_total]);

            foreach ($lignes as $l) {
                $pdo->prepare("INSERT INTO contenir (code_commande, code_article, quantite, prix_unitaire) VALUES (?, ?, ?, ?)")
                    ->execute([$code_commande, $l['code_article'], $l['quantite'], $l['prix_unitaire']]);
            }

            $pdo->prepare("INSERT INTO ventes (code_vente, code_commande, date_vente, montant_total) VALUES (?, ?, ?, ?)")
                ->execute([$code_vente, $code_commande, $date_commande, $montant_total]);

            $pdo->commit();
            $succes = "✅ Vente enregistrée ! Code : <strong>$code_vente</strong> | Total : <strong>" . number_format($montant_total, 0, ',', ' ') . " FCFA</strong>";

        } catch (Exception $e) {
            $pdo->rollBack();
            $erreur = "❌ Erreur : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Effectuer une Vente - ENEAM</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; min-height: 100vh; }
        .navbar { background: #1a237e; color: white; display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; }
        .navbar span { font-size: 18px; font-weight: bold; }
        .main { padding: 30px; max-width: 1000px; margin: 0 auto; }
        .card { background: white; border-radius: 12px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .card h3 { color: #1a237e; margin-bottom: 20px; font-size: 18px; border-bottom: 2px solid #e8eaf6; padding-bottom: 10px; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #444; margin-bottom: 5px; }
        .form-group input, .form-group select { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; outline: none; }
        .form-group input:focus, .form-group select:focus { border-color: #1a237e; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 15px; }
        thead { background: #1a237e; color: white; }
        thead th { padding: 10px 12px; text-align: left; }
        tbody tr:nth-child(even) { background: #f5f7ff; }
        tbody td { padding: 8px 12px; border-bottom: 1px solid #eee; }
        tbody select, tbody input[type="number"] { width: 100%; padding: 7px 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; outline: none; }
        .prix-affiche { font-weight: bold; color: #2e7d32; }
        .total-bar { background: #1a237e; color: white; padding: 18px 25px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; font-size: 22px; font-weight: bold; margin-bottom: 20px; }
        .actions { display: flex; gap: 15px; flex-wrap: wrap; }
        .btn { padding: 12px 25px; border: none; border-radius: 8px; font-size: 14px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-success { background: #2e7d32; color: white; }
        .btn-primary { background: #1a237e; color: white; }
        .btn-danger  { background: #c62828; color: white; }
        .btn-add { background: #f57f17; color: white; border: none; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: bold; cursor: pointer; margin-bottom: 10px; }
        .btn-del { background: #ffebee; color: #c62828; border: 1px solid #c62828; padding: 5px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; }
        .btn-del:hover { background: #c62828; color: white; }
        .message { padding: 14px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .succes { background: #e8f5e9; color: #2e7d32; }
        .erreur { background: #ffebee; color: #c62828; }
    </style>
</head>
<body>

<div class="navbar">
    <span>UAC</span>
    <span>🛒 Effectuer une Vente</span>
    <span>ENEAM</span>
</div>

<div class="main">

    <?php if ($succes): ?>
        <div class="message succes"><?= $succes ?> — <a href="listevente.php">Voir les ventes</a></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <div class="message erreur"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="POST">

        <!-- CLIENT -->
        <div class="card">
            <h3>📋 Informations de la commande</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Client</label>
                    <select name="code_client" required onchange="afficherClient(this)">
                        <option value="">-- Choisir un client --</option>
                        <?php foreach ($clients as $cl): ?>
                            <option value="<?= $cl['code_client'] ?>"
                                data-ville="<?= htmlspecialchars($cl['ville']) ?>"
                                data-mail="<?= htmlspecialchars($cl['mail']) ?>">
                                <?= htmlspecialchars($cl['prenom'].' '.$cl['nom']) ?> (<?= $cl['code_client'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date_commande" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" id="ville" readonly style="background:#f5f5f5;">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" id="mail" readonly style="background:#f5f5f5;">
                </div>
            </div>
        </div>

        <!-- ARTICLES -->
        <div class="card">
            <h3>📦 Articles commandés</h3>
            <button type="button" class="btn-add" onclick="ajouterLigne()">➕ Ajouter un article</button>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Article</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="tbody"></tbody>
            </table>
        </div>

        <!-- TOTAL -->
        <div class="total-bar">
            <span>💰 TOTAL</span>
            <span id="total">0 FCFA</span>
        </div>

        <!-- BOUTONS -->
        <div class="actions">
            <button type="submit" name="enregistrer" class="btn btn-success">✅ Enregistrer</button>
            <a href="listevente.php" class="btn btn-primary">📋 Liste ventes</a>
            <a href="accueil.php" class="btn btn-danger">🚪 Quitter</a>
        </div>

    </form>
</div>

<script>
// Données articles depuis PHP
const ARTICLES = {};
<?php foreach ($articles as $a): ?>
ARTICLES["<?= $a['code_article'] ?>"] = { nom: "<?= addslashes($a['designation']) ?>", prix: <?= floatval($a['prix']) ?> };
<?php endforeach; ?>

let n = 0;

// Ajouter une ligne au chargement
window.addEventListener('load', () => ajouterLigne());

function ajouterLigne() {
    n++;
    const id = n;

    // Construire les options
    let opts = '<option value="">-- Choisir --</option>';
    for (const code in ARTICLES) {
        opts += `<option value="${code}">${ARTICLES[code].nom} (${code})</option>`;
    }

    const tr = document.createElement('tr');
    tr.id = 'row' + id;
    tr.innerHTML = `
        <td>${id}</td>
        <td>
            <select name="code_article[]" id="sel${id}" onchange="recalculer(${id})">
                ${opts}
            </select>
        </td>
        <td><span id="pu${id}" class="prix-affiche">0 FCFA</span></td>
        <td>
            <input type="number" name="quantite[]" id="qte${id}"
                   value="1" min="1"
                   oninput="recalculer(${id})"
                   onchange="recalculer(${id})"
                   style="width:80px;">
        </td>
        <td><span id="st${id}" class="prix-affiche">0 FCFA</span></td>
        <td><button type="button" class="btn-del" onclick="supprimer(${id})">🗑</button></td>
    `;
    document.getElementById('tbody').appendChild(tr);
}

function recalculer(id) {
    const code = document.getElementById('sel' + id).value;
    const qte  = parseInt(document.getElementById('qte' + id).value) || 0;

    if (!code || !ARTICLES[code]) {
        document.getElementById('pu' + id).textContent = '0 FCFA';
        document.getElementById('st' + id).textContent = '0 FCFA';
    } else {
        const prix  = ARTICLES[code].prix;
        const stot  = prix * qte;
        document.getElementById('pu' + id).textContent = fmt(prix) + ' FCFA';
        document.getElementById('st' + id).textContent = fmt(stot) + ' FCFA';
    }
    majTotal();
}

function majTotal() {
    let total = 0;
    document.querySelectorAll('[id^="st"]').forEach(el => {
        total += parseFloat(el.textContent.replace(/\s/g,'').replace('FCFA','')) || 0;
    });
    document.getElementById('total').textContent = fmt(total) + ' FCFA';
}

function supprimer(id) {
    if (document.querySelectorAll('#tbody tr').length <= 1) {
        alert('Il faut au moins un article !');
        return;
    }
    document.getElementById('row' + id).remove();
    majTotal();
}

function afficherClient(sel) {
    const opt = sel.options[sel.selectedIndex];
    document.getElementById('ville').value = opt.dataset.ville || '';
    document.getElementById('mail').value  = opt.dataset.mail  || '';
}

function fmt(n) {
    return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
}
</script>

</body>
</html>