<?php
// Fichier: config.php

// 1. Démarrer la session (on en aura besoin partout)
session_start();

// 2. Connexion à la BDD
$serveur = "localhost";
$utilisateur = "root"; // Ton utilisateur (souvent "root")
$mot_de_passe = ""; // Ton mot de passe (souvent vide sur WAMP/MAMP)
$nom_base_de_donnees = "epsitech_db"; // Le nom de ta BDD
$charset = "utf8mb4";

try {
    $dsn = "mysql:host=$serveur;dbname=$nom_base_de_donnees;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    // $pdo est notre variable de connexion
    $pdo = new PDO($dsn, $utilisateur, $mot_de_passe, $options);
    
} catch(PDOException $e) {
    // En cas d'erreur, on arrête tout
    die("ERREUR DE CONNEXION BDD : " . $e->getMessage());
}
?>