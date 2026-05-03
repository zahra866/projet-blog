<?php
require 'config_blog.php';

// Filtre catégorie (optionnel)
$filtreCategorie = '';
$where = '';
$params = [];
$types = '';

if (isset($_GET['categorie']) && $_GET['categorie'] !== '') {
    $filtreCategorie = trim($_GET['categorie']);
    $filtreCategorie = htmlspecialchars($filtreCategorie, ENT_QUOTES, 'UTF-8');

    $where = "WHERE categorie = ?";
    $params[] = $filtreCategorie;
    $types .= 's';
}

// Requête
$sql = "SELECT ID, titre, annonce, date_billet, categorie
        FROM billets_blog
        $where
        ORDER BY date_billet DESC";

$stmt = $conn->prepare($sql);

if ($where !== '') {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$res = $stmt->get_result();

$billets = [];
while ($row = $res->fetch_assoc()) {
    $billets[] = $row;
}

// Smarty
$smarty->assign('titre', 'Accueil du blog');
$smarty->assign('billets', $billets);
$smarty->assign('filtreCategorie', $filtreCategorie);
$smarty->display('index_blog.tpl');
