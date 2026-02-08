<?php
require 'config.php';

// --- SÉCURITÉ ADMIN ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// 1. Vérifier si un ID est passé
if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}
$user_id = intval($_GET['id']);

// 2. Récupérer les infos de l'utilisateur
try {
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if (!$user) {
        die("Utilisateur non trouvé.");
    }
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Utilisateur - EpsiTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ... (mêmes styles que admin_add_user.php) ... */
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
                <h2>Modifier l'Utilisateur</h2>
                <a href="admin_dashboard.php">Retour</a>
            </div>

             <?php
            // Affichage des erreurs éventuelles
            if (isset($_GET['erreur']) && $_GET['erreur'] == 'email_existe') {
                echo '<div class="error-message">Cet email est déjà utilisé par un autre compte.</div>';
            }
            ?>

            <form action="admin_action_user.php" method="POST">
                <input type="hidden" name="action" value="modifier">
                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="role">Rôle</label>
                    <select id="role" name="role" required>
                        <option value="client" <?php echo ($user['role'] == 'client') ? 'selected' : ''; ?>>Client</option>
                        <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="mot_de_passe">Nouveau Mot de passe (optionnel)</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe">
                    <small>Laissez vide pour ne pas changer le mot de passe.</small>
                </div>
                
                <button type="submit" class="btn-submit">Mettre à jour</button>
            </form>
        </div>
    </main>
</body>
</html>