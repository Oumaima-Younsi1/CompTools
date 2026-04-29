<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
include 'connectSQL.php';

$total = 0;
$items = [];

// Même mapping que index.php
$images = [
    'Acer Nitro'                        => 'AcerNitro.jpg',
    'AMD RX 6700 XT'                    => 'AMDRX6700XT.png',
    'AMD Ryzen 9 7900X'                 => 'AMDRyzen97900X.png',
    'ASUS ZenBook 14'                   => 'ASUSZenBook14.png',
    'Câble HDMI 2m 4K Ultra HD'         => 'CâbleHDMI2m4KUltraHD.png',
    'Casque HyperX Cloud II'            => 'CasqueHyperXCloudII.png',
    'Clavier Gaming RGB'                => 'ClavierGamingRGB.png',
    'Clé USB 128GB SanDisk Ultra'       => 'CléUSB128GBSanDiskUltra.png',
    'Intel Core i5'                     => 'IntelCorei5.png',
    'Lenovo IdeaPad Slim 3'             => 'LenovoIdeaPadSlim3.png',
    'PG Gaming RTX 4060'                => 'PGGamingRTX4060.png',
    'RAM 16GB Corsair'                  => 'ram16gbcorsair.png',
    'RTX 4060 GPU'                      => 'RTX4060GPU.png',
    'Sac PC renforcé Anti-choc 15.6'    => 'SacPCrenforcéAntichoc156Waterproof.png',
    'Sac à dos Dell Executive Laptop'   => 'SacàdosDellExecutiveLapto_Bag.png',
    'Souris Logitech G502'              => 'SourisLogitchG502.png',
    'SSD 1TB Kingston NV2'              => 'SSD1TBKingstonNV2.png',
    'SSD externe Samsung T7 500GB'      => 'SSDexterneSamsungT7500GB.png',
    'SSD Samsung 980 Pro 500GB'         => 'SSDSamsung980Pro500GB.png',
    'Webcam HD Logitech C920'           => 'WebcamHDLogitechC920.png',
];

function getImage($nom, $images) {
    if (isset($images[$nom])) return 'photo_panier/' . $images[$nom];
    foreach ($images as $key => $file) {
        if (stripos($nom, $key) !== false || stripos($key, $nom) !== false)
            return 'photo_panier/' . $file;
    }
    return 'photo_panier/default.png';
}

if (!empty($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $idPro => $qte) {
        $stmt = $pdo->prepare("SELECT * FROM produit WHERE idpro = ?");
        $stmt->execute([$idPro]);
        $produit = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($produit) {
            $sous_total = $produit['prix'] * $qte;
            $total += $sous_total;
            $items[] = ['produit' => $produit, 'qte' => $qte, 'sous_total' => $sous_total];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Panier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🛒 Mon Panier</h1>
    <nav>
        <a href="index.php" class="nav-cart">← Continuer mes achats</a>
        <a href="logout.php" class="nav-logout">Déconnexion</a>
    </nav>
</header>

<div class="container">
    <?php if (empty($items)): ?>
        <div class="empty-cart">
            <p>🛒 Votre panier est vide.</p>
            <a href="index.php" class="btn-add">Voir les produits</a>
        </div>
    <?php else: ?>
        <div class="cart-table">
            <div class="cart-header">
                <span>Produit</span>
                <span>Prix unitaire</span>
                <span>Quantité</span>
                <span>Sous-total</span>
                <span>Actions</span>
            </div>

            <?php foreach ($items as $item):
                $p = $item['produit'];
                $img = getImage($p['nom'], $images);
            ?>
            <div class="cart-row">
                <span class="cart-name">
                    <img src="<?= $img ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                    <?= htmlspecialchars($p['nom']) ?>
                </span>
                <span><?= number_format($p['prix'], 2) ?> DT</span>
                <span class="qte-control">
                    <a href="diminuer.php?id=<?= $p['idpro'] ?>" class="btn-moins">−</a>
                    <strong><?= $item['qte'] ?></strong>
                    <a href="modifier.php?id=<?= $p['idpro'] ?>" class="btn-plus">+</a>
                </span>
                <span class="cart-subtotal"><?= number_format($item['sous_total'], 2) ?> DT</span>
                <span>
                    <a href="supprimer.php?id=<?= $p['idpro'] ?>" class="btn-del" title="Supprimer">🗑</a>
                </span>
            </div>
            <?php endforeach; ?>

            <div class="cart-total">
                <strong>Total : <?= number_format($total, 2) ?> DT</strong>
                <a href="valider.php" class="btn-add">Valider la commande ✅</a>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>