<?php
// 1. Inclure la config (démarrage session + connexion BDD)
require 'config.php';

// 2. Vérifier si le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Récupérer les données du formulaire (en les nettoyant)
    $email = trim($_POST['email']);
    $mot_de_passe_clair = trim($_POST['mot_de_passe']);

    // 4. Rechercher l'utilisateur dans la BDD
    try {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $utilisateur = $stmt->fetch();

        // 5. Vérifier l'utilisateur ET le mot de passe
        // password_verify() compare le mdp en clair ('admin123')
        // avec le mdp haché dans la BDD
        if ($utilisateur && password_verify($mot_de_passe_clair, $utilisateur['mot_de_passe'])) {
            
            // ===== CONNEXION RÉUSSIE =====
            
            // 6. On stocke les infos de l'utilisateur en session
            $_SESSION['user_id'] = $utilisateur['id'];
            $_SESSION['user_nom'] = $utilisateur['nom'];
            $_SESSION['user_role'] = $utilisateur['role'];

            // 7. On redirige en fonction du RÔLE
            if ($utilisateur['role'] == 'admin') {
                // C'est un ADMIN ! On l'envoie vers le tableau de bord
                header("Location: admin_dashboard.php");
                exit();
            } else {
                // C'est un client normal
                header("Location: index.php");
                exit();
            }

        } else {
            // ===== ÉCHEC DE LA CONNEXION =====
            // Mot de passe incorrect ou email non trouvé
            header("Location: login.php?erreur=identifiants");
            exit();
        }

    } catch (PDOException $e) {
        // En production, il serait mieux de logger l'erreur que de l'afficher.
        die("Erreur lors de la connexion : " . $e->getMessage());
    }
    
} else {
    // Si quelqu'un essaie d'accéder à ce script directement
    header("Location: login.php");
    exit();
}
?>