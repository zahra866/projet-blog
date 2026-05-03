<?php
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', 1);

require_once __DIR__ . '/smarty/Smarty.class.php';

// Connexion MySQL (MAMP)
$conn = new mysqli("localhost", "root", "root", "blog", 8889);

if ($conn->connect_error) {
    die("Erreur connexion MySQL : " . $conn->connect_error);
}

// Configuration Smarty
$smarty = new Smarty();
$smarty->setTemplateDir(__DIR__ . '/templates/');
$smarty->setCompileDir(__DIR__ . '/templates_c/');
?>
