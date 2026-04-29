<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$id = (int)$_GET['id'];

if (isset($_SESSION['panier'][$id])) {
    if ($_SESSION['panier'][$id] > 1) {
        $_SESSION['panier'][$id]--;
    } else {
        unset($_SESSION['panier'][$id]); // si qte = 1, on supprime
    }
}

header("Location: panier.php");