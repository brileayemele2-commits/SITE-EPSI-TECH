<?php
// --- BLOC POUR VOIR LES ERREURS ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// ---------------------------------

// On inclut la config (démarrage session + connexion BDD)
// UNE SEULE FOIS
require 'config.php';

// Initialiser le panier s'il n'existe pas
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Vérifier si une action est demandée
if (isset($_GET['action'])) {
    
    $action = $_GET['action'];
    // intval() convertit en nombre (sécurité)
    $id_produit = isset($_GET['id']) ? intval($_GET['id']) : 0;

    // --- ACTION "AJOUTER" ---
    if ($action == 'add' && $id_produit > 0) {
        
        // Si le produit est déjà dans le panier, on augmente la quantité
        if (isset($_SESSION['panier'][$id_produit])) {
            $_SESSION['panier'][$id_produit]++;
        } 
        // Sinon, on l'ajoute avec une quantité de 1
        else {
            $_SESSION['panier'][$id_produit] = 1;
        }
        
        // Rediriger l'utilisateur vers la page d'où il vient (ou l'accueil)
        // S'il y a un bug, remplacez la ligne ci-dessous par: header('Location: index.php');
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    // --- ACTION "SUPPRIMER" (pour la page panier) ---
    if ($action == 'remove' && $id_produit > 0) {
        if (isset($_SESSION['panier'][$id_produit])) {
            unset($_SESSION['panier'][$id_produit]); // On supprime l'article
        }
        // On redirige vers la page du panier
        header('Location: panier.php');
        exit();
    }
    
    // --- ACTION "VIDER LE PANIER" (pour la page panier) ---
    if ($action == 'clear') {
        $_SESSION['panier'] = []; // On vide le panier
        header('Location: panier.php');
        exit();
    }
}

// Si aucune action valide n'est spécifiée, on renvoie à l'accueil
header('Location: index.php');
exit();
?>