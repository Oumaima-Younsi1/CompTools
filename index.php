<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include "connectSQL.php";

$stmt = $pdo->query("SELECT * FROM produit");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

$nbPanier = isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;

// Correspondance nom produit => fichier image dans photos_panier/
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
    'PC Gaming RTX 4060'                => 'PCGamingRTX4060.png',
    'RAM 16GB Corsair'                  => 'ram16gbcorsair.png',
    'RTX 4060 GPU'                      => 'RTX4060GPU.png',
    'Sac PC renforcé Anti-choc 15.6'    => 'SacPCrenforcéAntichoc156Waterproof.png',
    'Sac à dos Dell Executive Laptop'   => 'SacadosDellExecutiveLaptopBag.png',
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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CompTools</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🖥️ CompTools</h1>
    <nav>
        <span>Bonjour, <b><?= htmlspecialchars($_SESSION['user']) ?></b></span>
        <a href="panier.php" class="nav-cart">
            🛒 Panier <span class="cart-count"><?= $nbPanier ?></span>
        </a>
        <a href="logout.php" class="nav-logout">Déconnexion</a>
    </nav>
</header>

<div class="container">
    <div class="product-grid">
        <?php foreach ($produits as $row): ?>
            <div class="product-card">
                <span class="badge"><?= htmlspecialchars($row['categorie']) ?></span>

                <div class="product-img">
                    <img src="<?= getImage($row['nom'], $images) ?>"
                         onerror="this.src='photo_panier/default.png'"
                         alt="<?= htmlspecialchars($row['nom']) ?>">
                </div>

                <h3><?= htmlspecialchars($row['nom']) ?></h3>
                <div class="price"><?= number_format($row['prix'], 2) ?> <span>DT</span></div>
                <a class="btn-add" href="ajouter.php?id=<?= $row['idpro'] ?>">+ Ajouter au panier</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>