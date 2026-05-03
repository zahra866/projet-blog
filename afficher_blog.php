<?php
require 'config_blog.php';

$id = isset($_GET['ID']) ? (int)$_GET['ID'] : 0;
if ($id <= 0) {
    die("ID invalide");
}

// Récupérer le billet
$stmt = $conn->prepare("SELECT * FROM billets_blog WHERE ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$billet = $stmt->get_result()->fetch_assoc();

if (!$billet) {
    die("Billet introuvable");
}

// Récupérer les commentaires
$stmt2 = $conn->prepare("SELECT * FROM commentaires_blog WHERE ID = ? ORDER BY date_comment DESC");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$resCom = $stmt2->get_result();

$commentaires = [];
while ($row = $resCom->fetch_assoc()) {
    $commentaires[] = $row;
}

$smarty->assign("billet", $billet);
$smarty->assign("commentaires", $commentaires);
$smarty->display("afficher_blog.tpl");

