<?php
session_start();
include 'connectSQL.php';

$produits = $pdo->query("SELECT * FROM produits")->fetchAll();
?>

<h2>Liste des produits</h2>

<?php foreach ($produits as $p): ?>
    <p>
        <?= $p['nom'] ?> - <?= $p['prix'] ?> DT
        <a href="ajouter.php?id=<?= $p['id'] ?>">Ajouter</a>
    </p>
<?php endforeach; ?>

<a href="panier.php">Voir panier</a>