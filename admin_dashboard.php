<?php
require 'config.php';

// --- SÉCURITÉ ADMIN ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$admin_nom = $_SESSION['user_nom'];

// --- RÉCUPÉRATION DES DONNÉES ---
try {
    // Catégories
    $categories_stmt = $pdo->query("SELECT * FROM categories ORDER BY nom");
    $categories = $categories_stmt->fetchAll();
    
    // Produits
    $produits_stmt = $pdo->query("SELECT p.*, c.nom AS categorie_nom FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id ORDER BY p.id DESC");
    $produits = $produits_stmt->fetchAll();

    // Utilisateurs (on récupère TOUS les utilisateurs maintenant)
    $users_stmt = $pdo->prepare("SELECT * FROM utilisateurs ORDER BY id DESC");
    $users_stmt->execute();
    $utilisateurs = $users_stmt->fetchAll();

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - EpsiTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ... (tous tes styles CSS sont ici) ... */
        .dashboard-container { max-width: 900px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f4f4f4; padding-bottom: 1rem; margin-bottom: 2rem; }
        .dashboard-header h2 { margin: 0; }
        .dashboard-header a { color: #dc3545; text-decoration: none; font-weight: bold; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .form-group textarea { min-height: 120px; resize: vertical; }
        .btn-submit { padding: 0.75rem 1.5rem; background: #28a745; color: white; border: none; border-radius: 5px; font-size: 1rem; font-weight: bold; cursor: pointer; grid-column: span 2; }
        .message-succes { background: #d4edda; color: #155724; padding: 1rem; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 1rem; text-align: center; }
        .message-erreur { background: #f8d7da; color: #721c24; padding: 1rem; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 1rem; text-align: center; }
        hr { border: 0; border-top: 2px solid #f4f4f4; margin: 2rem 0; }
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 1rem; } /* Renommé pour être générique */
        .admin-table th, .admin-table td { border: 1px solid #ddd; padding: 0.75rem; text-align: left; vertical-align: middle; }
        .admin-table th { background-color: #f9f9f9; }
        .admin-table img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
        .admin-table .actions a { text-decoration: none; padding: 5px 10px; border-radius: 5px; margin-right: 5px; display: inline-block; /* Pour l'espacement */ }
        .actions .modifier { background-color: #ffc107; color: #333; }
        .actions .supprimer { background-color: #dc3545; color: white; }
        .add-button-container { text-align: right; margin-bottom: 1rem; } /* Pour le bouton Ajouter */
        .add-button { background-color: #007bff; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    
    <main>
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h2>Tableau de Bord Admin</h2>
                <a href="logout.php">Se déconnecter</a>
            </div>
            
            <p>Bonjour, **<?php echo htmlspecialchars($admin_nom); ?>** !</p>
            <hr>

            <?php
            if (isset($_GET['succes'])) {
                $message = '';
                switch ($_GET['succes']) {
                    case 'ajout_produit': $message = 'Produit ajouté !'; break;
                    case 'modification_produit': $message = 'Produit modifié !'; break;
                    case 'suppression_produit': $message = 'Produit supprimé !'; break;
                    case 'ajout_user': $message = 'Utilisateur ajouté !'; break;
                    case 'modification_user': $message = 'Utilisateur modifié !'; break;
                    case 'suppression_user': $message = 'Utilisateur supprimé !'; break;
                }
                $class = (strpos($_GET['succes'], 'suppression') !== false) ? 'message-erreur' : 'message-succes';
                if ($message) echo "<div class='$class'>$message</div>";
            }
            if (isset($_GET['erreur'])) {
                $message = '';
                switch ($_GET['erreur']) {
                    case 'user_commandes': $message = 'Impossible de supprimer : cet utilisateur a des commandes.'; break;
                    case 'email_existe': $message = 'Erreur : cet email est déjà utilisé.'; break;
                }
                 if ($message) echo "<div class='message-erreur'>$message</div>";
            }
            ?>

            <h3>Ajouter un nouveau produit</h3>
            <form action="admin_action_produit.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="ajouter">
                <div class="form-grid">
                    <div class="form-group"><label for="nom">Nom du produit</label><input type="text" id="nom" name="nom" required></div>
                    <div class="form-group"><label for="categorie">Catégorie</label><select id="categorie" name="categorie_id" required><option value="">-- Choisir une catégorie --</option><?php foreach ($categories as $categorie): ?><option value="<?php echo $categorie['id']; ?>"><?php echo htmlspecialchars($categorie['nom']); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="prix">Prix (€)</label><input type="number" step="0.01" id="prix" name="prix" required></div>
                    <div class="form-group"><label for="stock">Stock disponible</label><input type="number" id="stock" name="stock" required></div>
                </div>
                <div class="form-group"><label for="description">Description</label><textarea id="description" name="description"></textarea></div>
                <div class="form-group"><label for="image">Image du produit</label><input type="file" id="image" name="image" accept="image/jpeg, image/png, image/webp"></div>
                <button type="submit" class="btn-submit">Ajouter le produit</button>
            </form>
            
            <hr>

            <h3>Gérer les produits existants</h3>
            <table class="admin-table">
                <thead><tr><th>Image</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if (empty($produits)): ?>
                        <tr><td colspan="6">Aucun produit trouvé.</td></tr>
                    <?php else: ?>
                        <?php foreach ($produits as $produit): ?>
                            <tr>
                                <td><img src="<?php echo htmlspecialchars($produit['image_url'] ?? 'images/default.png'); ?>" alt=""></td>
                                <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                                <td><?php echo htmlspecialchars($produit['categorie_nom'] ?? 'N/A'); ?></td>
                                <td><?php echo number_format($produit['prix'], 2, ',', ' '); ?> €</td>
                                <td><?php echo $produit['stock']; ?></td>
                                <td class="actions">
                                    <a href="admin_edit_produit.php?id=<?php echo $produit['id']; ?>" class="modifier">Modifier</a>
                                    <a href="admin_action_produit.php?action=supprimer&id=<?php echo $produit['id']; ?>" class="supprimer" onclick="return confirm('Êtes-vous sûr ?');">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <hr>

            <h3>Gérer les utilisateurs</h3>
            
            <div class="add-button-container">
                <a href="admin_add_user.php" class="add-button">Ajouter un utilisateur</a>
            </div>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($utilisateurs)): ?>
                        <tr><td colspan="5">Aucun utilisateur trouvé.</td></tr>
                    <?php else: ?>
                        <?php foreach ($utilisateurs as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['nom']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['role']); ?></td>
                                <td class="actions">
                                    <a href="admin_edit_user.php?id=<?php echo $user['id']; ?>" class="modifier">Modifier</a>
                                    
                                    <?php // On ne peut pas supprimer l'admin principal (lui-même) ?>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <a href="admin_action_user.php?action=supprimer&id=<?php echo $user['id']; ?>" class="supprimer" onclick="return confirm('Êtes-vous sûr ?');">Supprimer</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>