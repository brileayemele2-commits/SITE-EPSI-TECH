<?php
require 'config.php';

// 1. Vérifier si le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Récupérer et nettoyer les données
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $mdp1 = trim($_POST['mot_de_passe']);
    $mdp2 = trim($_POST['mot_de_passe_confirm']);

    // 3. Validation
    
    // V1: Les mots de passe correspondent-ils ?
    if ($mdp1 !== $mdp2) {
        header("Location: register.php?erreur=mdp_differents");
        exit();
    }
    
    // V2: L'email existe-t-il déjà ?
    try {
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email = ?");
        $stmt_check->execute([$email]);
        
        if ($stmt_check->fetchColumn() > 0) {
            // L'email existe déjà
            header("Location: register.php?erreur=email_existe");
            exit();
        }

        // 4. Tout est bon, on peut insérer l'utilisateur
        
        // Hacher le mot de passe (IMPORTANT)
        $hash_mot_de_passe = password_hash($mdp1, PASSWORD_BCRYPT);
        
        // Insérer dans la BDD
        $stmt_insert = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
        // Le rôle sera 'client' par défaut, comme défini dans le SQL
        $stmt_insert->execute([$nom, $email, $hash_mot_de_passe]);
        
        // 5. Rediriger vers la page de connexion avec un message de succès
        header("Location: login.php?succes=inscription");
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de l'inscription : " . $e->getMessage());
    }

} else {
    // Rediriger si accès direct
    header("Location: register.php");
    exit();
}
?>