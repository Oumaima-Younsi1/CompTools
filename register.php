<?php
session_start();
include "connectSQL.php";

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom']);
    $prenom   = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $pdo->prepare("SELECT idclient FROM client WHERE email = ?");
    $check->execute([$email]);

    if ($check->fetch()) {
        $error = "Cet email est déjà utilisé.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO client (nom, prenom, telephone, email, mot_de_passe) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $telephone, $email, $password]);
        $success = "Compte créé avec succès !";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription – Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-box">
    <div class="login-logo">✨</div>
    <h2>Créer un compte</h2>

    <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert success"><?= $success ?> <a href="login.php">Se connecter</a></div><?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" placeholder="Votre nom" required>
        </div>
        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom" placeholder="Votre prénom" required>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="tel" name="telephone" placeholder="Ex: 55 123 456" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="vous@exemple.com" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-login">Créer le compte</button>
    </form>

    <p class="register-link">Déjà inscrit ? <a href="login.php">Se connecter</a></p>
</div>

</body>
</html>