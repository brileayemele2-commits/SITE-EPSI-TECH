<?php
require 'config.php';

// --- SÉCURITÉ ADMIN ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    die("Accès non autorisé.");
}

// ==========================================================
// CAS 1 : AJOUTER UN UTILISATEUR (POST)
// ==========================================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'ajouter') {
    
    // 1. Récupérer les données
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $mdp_clair = trim($_POST['mot_de_passe']);
    $role = trim($_POST['role']);

    // 2. Validation
    if (empty($nom) || empty($email) || empty($mdp_clair) || !in_array($role, ['client', 'admin'])) {
        die("Données invalides."); // Message d'erreur simple
    }

    try {
        // 3. Vérifier si l'email existe déjà
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email = ?");
        $stmt_check->execute([$email]);
        if ($stmt_check->fetchColumn() > 0) {
            header("Location: admin_add_user.php?erreur=email_existe");
            exit();
        }

        // 4. Hacher le mot de passe
        $hash_mot_de_passe = password_hash($mdp_clair, PASSWORD_BCRYPT);

        // 5. Insérer l'utilisateur
        $stmt_insert = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)");
        $stmt_insert->execute([$nom, $email, $hash_mot_de_passe, $role]);

        // 6. Rediriger
        header("Location: admin_dashboard.php?succes=ajout_user");
        exit();

    } catch (PDOException $e) { die("Erreur BDD : " . $e->getMessage()); }
}

// ==========================================================
// CAS 2 : MODIFIER UN UTILISATEUR (POST)
// ==========================================================
elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'modifier') {

    // 1. Récupérer les données
    $user_id = intval($_POST['user_id']);
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $mdp_clair = trim($_POST['mot_de_passe']); // Peut être vide
    $role = trim($_POST['role']);

    // 2. Validation
    if ($user_id <= 0 || empty($nom) || empty($email) || !in_array($role, ['client', 'admin'])) {
        die("Données invalides.");
    }

    try {
        // 3. Vérifier si le nouvel email est déjà pris PAR UN AUTRE utilisateur
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email = ? AND id != ?");
        $stmt_check->execute([$email, $user_id]);
        if ($stmt_check->fetchColumn() > 0) {
            header("Location: admin_edit_user.php?id=$user_id&erreur=email_existe");
            exit();
        }

        // 4. Préparer la requête UPDATE
        // On ne met à jour le mot de passe QUE s'il n'est pas vide
        if (!empty($mdp_clair)) {
            $hash_mot_de_passe = password_hash($mdp_clair, PASSWORD_BCRYPT);
            $stmt_update = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ?, mot_de_passe = ?, role = ? WHERE id = ?");
            $params = [$nom, $email, $hash_mot_de_passe, $role, $user_id];
        } else {
            // Pas de nouveau mot de passe fourni
            $stmt_update = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ?, role = ? WHERE id = ?");
            $params = [$nom, $email, $role, $user_id];
        }

        // 5. Exécuter la mise à jour
        $stmt_update->execute($params);

        // 6. Rediriger
        header("Location: admin_dashboard.php?succes=modification_user");
        exit();

    } catch (PDOException $e) { die("Erreur BDD : " . $e->getMessage()); }
}

// ==========================================================
// CAS 3 : SUPPRIMER UN UTILISATEUR (GET)
// ==========================================================
elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['action']) && $_GET['action'] == 'supprimer') {

    // ... (code de suppression inchangé) ...
    $user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($user_id > 0 && $user_id != $_SESSION['user_id']) { // Sécurité : ne pas se supprimer soi-même
        try {
            $stmt_check = $pdo->prepare("SELECT role FROM utilisateurs WHERE id = ?");
            $stmt_check->execute([$user_id]);
            $role_to_delete = $stmt_check->fetchColumn();

            if ($role_to_delete == 'client') {
                $stmt_delete = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
                $stmt_delete->execute([$user_id]);
                header("Location: admin_dashboard.php?succes=suppression_user");
                exit();
            } elseif ($role_to_delete == 'admin') {
                // On peut décider d'interdire la suppression d'autres admins
                die("Suppression d'admin non autorisée via ce script.");
            }
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                header("Location: admin_dashboard.php?erreur=user_commandes");
                exit();
            }
            die("Erreur BDD : " . $e->getMessage());
        }
    }
}

// Si aucune action ne correspond
else {
    header("Location: admin_dashboard.php");
    exit();
}
?>