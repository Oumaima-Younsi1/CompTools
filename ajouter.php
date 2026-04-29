<?php
// ajouter.php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$id = (int)$_GET['id'];
if (!isset($_SESSION['panier'])) $_SESSION['panier'] = [];
isset($_SESSION['panier'][$id]) ? $_SESSION['panier'][$id]++ : $_SESSION['panier'][$id] = 1;
header("Location: panier.php");