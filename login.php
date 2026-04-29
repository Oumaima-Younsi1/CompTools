<?php
session_start();
include "connectSQL.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM client WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user'] = $user['prenom'] . ' ' . $user['nom'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion – Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-box">
    <div class="login-logo">🛒</div>
    <h2>Bienvenue</h2>
    <p class="login-sub">Connectez-vous pour continuer</p>

    <?php if ($error): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" autocomplete="off">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="vous@exemple.com" autocomplete="off" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="••••••••" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn-login">Se connecter</button>
    </form>

    <p class="register-link">Pas de compte ? <a href="register.php">Créer un compte</a></p>
</div>

</body>
</html>