<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$id = (int)$_GET['id'];
unset($_SESSION['panier'][$id]);
header("Location: panier.php");