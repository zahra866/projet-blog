<?php
require 'config_blog.php';

/**
 * Mode 1 : si on reçoit le formulaire (POST), on insère en BDD
 * Mode 2 : sinon, on affiche le formulaire (template Smarty)
 */

if (isset($_POST['submit'])) {
    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');

    // Sécurité / nettoyage
    $titre = htmlspecialchars($titre, ENT_QUOTES, 'UTF-8');
    $contenu = htmlspecialchars($contenu, ENT_QUOTES, 'UTF-8');
    $categorie = htmlspecialchars($categorie, ENT_QUOTES, 'UTF-8');

    // "annonce" = extrait sans balises (comme le sujet)
    $annonce = strip_tags($contenu);
    $annonce = mb_substr($annonce, 0, 150);

    // Insertion
    $stmt = $conn->prepare("
        INSERT INTO billets_blog (titre, contenu, annonce, date_billet, categorie)
        VALUES (?, ?, ?, NOW(), ?)
    ");
    $stmt->bind_param("ssss", $titre, $contenu, $annonce, $categorie);
    $stmt->execute();

    // Récupérer l'ID du billet ajouté
    $id = $conn->insert_id;

    // Redirection vers l'affichage du billet
    header("Location: afficher_blog.php?ID=" . $id);
    exit;
}

// Affichage du formulaire
$smarty->assign('titre', 'Nouveau billet');
$smarty->display('edition_blog.tpl');
