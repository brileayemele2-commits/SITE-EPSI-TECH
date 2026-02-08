<?php
require 'config.php';

// --- SÉCURITÉ ADMIN ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// 1. Vérifier si un ID de produit est passé
if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$produit_id = intval($_GET['id']);

try {
    // 2. Récupérer les infos du produit à modifier
    $stmt_produit = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt_produit->execute([$produit_id]);
    $produit = $stmt_produit->fetch();

    if (!$produit) {
        die("Produit non trouvé.");
    }

    // 3. Récupérer toutes les catégories (pour le menu déroulant)
    $categories_stmt = $pdo->query("SELECT * FROM categories ORDER BY nom");
    $categories = $categories_stmt->fetchAll();

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le produit - EpsiTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container { max-width: 900px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f4f4f4; padding-bottom: 1rem; margin-bottom: 2rem; }
        .dashboard-header h2 { margin: 0; }
        .dashboard-header a { color: #555; text-decoration: none; font-weight: bold; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .form-group textarea { min-height: 120px; resize: vertical; }
        .btn-submit { padding: 0.75rem 1.5rem; background: #007bff; color: white; border: none; border-radius: 5px; font-size: 1rem; font-weight: bold; cursor: pointer; grid-column: span 2; }
        .current-image { margin-top: 10px; }
        .current-image img { max-width: 100px; height: auto; border-radius: 5px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <main>
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h2>Modifier le produit</h2>
                <a href="admin_dashboard.php">Retour au tableau de bord</a>
            </div>

            <form action="admin_action_produit.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="modifier">
                <input type="hidden" name="produit_id" value="<?php echo $produit['id']; ?>">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nom">Nom du produit</label>
                        <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($produit['nom']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="categorie">Catégorie</label>
                        <select id="categorie" name="categorie_id" required>
                            <?php foreach ($categories as $categorie): ?>
                                <option value="<?php echo $categorie['id']; ?>" <?php echo ($categorie['id'] == $produit['categorie_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($categorie['nom']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="prix">Prix (€)</label>
                        <input type="number" step="0.01" id="prix" name="prix" value="<?php echo $produit['prix']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock disponible</label>
                        <input type="number" id="stock" name="stock" value="<?php echo $produit['stock']; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?php echo htmlspecialchars($produit['description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="image">Image du produit</label>
                    <p>Laissez vide pour conserver l'image actuelle.</p>
                    <input type="file" id="image" name="image" accept="image/jpeg, image/png, image/webp">
                    
                    <div class="current-image">
                        <p>Image actuelle :</p>
                        <img src="<?php echo htmlspecialchars($produit['image_url']); ?>" alt="Image actuelle">
                    </div>
                </div>

                <button type="submit" class="btn-submit">Mettre à jour le produit</button>
            </form>
        </div>
    </main>
</body>
</html>