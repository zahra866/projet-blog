<?php
require 'config_blog.php';

// Récupération de l'ID
$id = isset($_GET['ID']) ? (int)$_GET['ID'] : 0;

if ($id <= 0) {
    die("ID invalide");
}

// Supprimer les commentaires liés au billet
$stmt1 = $conn->prepare("DELETE FROM commentaires_blog WHERE ID = ?");
$stmt1->bind_param("i", $id);
$stmt1->execute();

// Supprimer le billet
$stmt2 = $conn->prepare("DELETE FROM billets_blog WHERE ID = ?");
$stmt2->bind_param("i", $id);
$stmt2->execute();

// Redirection vers l'accueil
header("Location: index_blog.php");
exit;
