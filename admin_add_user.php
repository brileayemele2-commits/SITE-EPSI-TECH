<?php
require 'config.php';

// --- SÉCURITÉ ADMIN ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Utilisateur - EpsiTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container { max-width: 600px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f4f4f4; padding-bottom: 1rem; margin-bottom: 2rem; }
        .dashboard-header h2 { margin: 0; }
        .dashboard-header a { color: #555; text-decoration: none; font-weight: bold; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-submit { padding: 0.75rem 1.5rem; background: #007bff; color: white; border: none; border-radius: 5px; font-size: 1rem; font-weight: bold; cursor: pointer; }
        .error-message { background: #f8d7da; color: #721c24; padding: 1rem; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 1rem; text-align: center; }
    </style>
</head>
<body>
    <main>
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h2>Ajouter un Utilisateur</h2>
                <a href="admin_dashboard.php">Retour</a>
            </div>

            <?php
            // Affichage des erreurs éventuelles
            if (isset($_GET['erreur']) && $_GET['erreur'] == 'email_existe') {
                echo '<div class="error-message">Cet email est déjà utilisé.</div>';
            }
            ?>

            <form action="admin_action_user.php" method="POST">
                <input type="hidden" name="action" value="ajouter">
                
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                </div>
                <div class="form-group">
                    <label for="role">Rôle</label>
                    <select id="role" name="role" required>
                        <option value="client">Client</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-submit">Ajouter</button>
            </form>
        </div>
    </main>
</body>
</html>