<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
include 'connectSQL.php';

if (empty($_SESSION['panier'])) {
    header("Location: panier.php"); exit;
}

// Récupérer idclient depuis la session
$stmt = $pdo->prepare("SELECT idclient FROM client WHERE CONCAT(prenom, ' ', nom) = ?");
$stmt->execute([$_SESSION['user']]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);
$idclient = $client['idclient'];

// Calculer le total
$total = 0;
foreach ($_SESSION['panier'] as $idpro => $qte) {
    $stmt = $pdo->prepare("SELECT prix FROM produit WHERE idpro = ?");
    $stmt->execute([$idpro]);
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($produit) $total += $produit['prix'] * $qte;
}

// Insérer la commande
$stmt = $pdo->prepare("INSERT INTO commande (idclient, date_commande, total) VALUES (?, NOW(), ?)");
$stmt->execute([$idclient, $total]);
$commande_id = $pdo->lastInsertId();

// Insérer les détails
foreach ($_SESSION['panier'] as $idpro => $qte) {
    $stmt = $pdo->prepare("SELECT prix FROM produit WHERE idpro = ?");
    $stmt->execute([$idpro]);
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($produit) {
        $stmt2 = $pdo->prepare("INSERT INTO details_commande (idc, idpro, quantite, prixunitaire) VALUES (?, ?, ?, ?)");
        $stmt2->execute([$commande_id, $idpro, $qte, $produit['prix']]);
    }
}

unset($_SESSION['panier']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande validée</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>✅ Confirmation</h1></header>
<div class="container" style="text-align:center; padding:60px 20px;">
    <h2 style="color:var(--primary); margin-bottom:12px;">Commande validée avec succès !</h2>
    <p style="color:var(--muted); margin-bottom:28px;">Merci pour votre achat 🎉</p>
    <a href="index.php" class="btn-add">← Retour à la boutique</a>
</div>
</body>
</html>