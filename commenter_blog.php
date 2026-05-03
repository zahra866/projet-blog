<?php
require 'config_blog.php';

$id = isset($_POST['ID']) ? (int)$_POST['ID'] : 0;
$nom = trim($_POST['nom'] ?? '');
$comment = trim($_POST['comment'] ?? '');

if ($id <= 0 || $nom === '' || $comment === '') {
    die("Données invalides");
}

$nom = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
$comment = htmlspecialchars($comment, ENT_QUOTES, 'UTF-8');

// Vérifier que le billet existe
$stmt = $conn->prepare("SELECT ID FROM billets_blog WHERE ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();

if (!$exists) {
    die("Billet introuvable");
}

// Insérer commentaire
$stmt2 = $conn->prepare("INSERT INTO commentaires_blog (nom, comment, ID) VALUES (?, ?, ?)");
$stmt2->bind_param("ssi", $nom, $comment, $id);
$stmt2->execute();

header("Location: afficher_blog.php?ID=" . $id);
exit;

