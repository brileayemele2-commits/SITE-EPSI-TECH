<?php
// On inclut la connexion à la BDD (et session_start())
require 'config.php';

// Initialiser le panier s'il n'existe pas
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Calculer le nombre total d'articles (somme des quantités)
$total_articles_panier = 0;
foreach ($_SESSION['panier'] as $id_produit => $quantite) {
    $total_articles_panier += $quantite;
}

// --- GESTION DE LA RECHERCHE ---
$terme_recherche = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $terme_recherche = trim($_GET['search']);
}

// On récupère les produits
try {
    // On prépare la base de la requête
    $sql = "SELECT * FROM produits WHERE stock > 0";
    $params = [];

    // Si un terme de recherche est présent, on ajoute une condition WHERE
    if (!empty($terme_recherche)) {
        // On cherche dans le nom OU la description
        $sql .= " AND (nom LIKE ? OR description LIKE ?)";
        // Le '%' est un joker : on cherche le terme n'importe où
        $params[] = '%' . $terme_recherche . '%';
        $params[] = '%' . $terme_recherche . '%';
    }

    // On ajoute le tri
    $sql .= " ORDER BY id DESC";

    // On exécute la requête préparée (plus sécurisé)
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $produits = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Erreur : Impossible de récupérer les produits. " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EpsiTech - Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="container">
            <div class="logo">
            <img src="ui.jpeg" alt=""></div>
            <div class="search-icônes">
                <div class="search-container">
                    <form action="index.php" method="GET">
                        <input type="text" name="search" placeholder="Rechercher un produit..." value="<?php echo htmlspecialchars($terme_recherche); ?>">
                        <button type="submit"><img src="search.png" alt=""></button>
                    </form>
                </div>
                <nav>
                    <ul>
                        <li><a href="index.php"><img src="home.png" alt=""></a></li>
                        <li><a href="panier.php"><img src="shop.png" alt=""> <?php
                            if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
                                echo '(' . array_sum($_SESSION['panier']) . ')';
                            } else { echo '(0)'; }
                        ?></a></li>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php if ($_SESSION['user_role'] == 'admin'): ?>
                                <li><a href="admin_dashboard.php">Admin</a></li>
                            <?php endif; ?>
                            <li><a href="#"><img src="conn.png" alt=""></a></li>
                            <li><a href="logout.php"><img src="logout.png" ></a></li>
                        <?php else: ?>
                            <li><a href="login.php"><img src="conn.png" alt=""></a></li>
                            <li><a href="register.php"><img src="ins.png" alt=""></a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">

            
            <h2><?php echo !empty($terme_recherche) ? 'Résultats pour "' . htmlspecialchars($terme_recherche) . '"' : 'Nos Produits'; ?></h2>
            
            <div class="produits-liste">
                <?php if (empty($produits)): ?>
                    <p>Aucun produit trouvé <?php echo !empty($terme_recherche) ? 'pour "' . htmlspecialchars($terme_recherche) . '"' : 'pour le moment'; ?>.</p>
                <?php else: ?>
                    <?php foreach ($produits as $produit): ?>
                        <div class="produit-carte">
                            <img src="<?php echo htmlspecialchars($produit['image_url']); ?>" alt="<?php echo htmlspecialchars($produit['nom']); ?>">
                            <h3><?php echo htmlspecialchars($produit['nom']); ?></h3>
                            <p class="description"><?php echo htmlspecialchars($produit['description']); ?></p>
                            <p class="prix"><?php echo number_format($produit['prix'], 2, ',', ' '); ?> €</p>
                            <a href="panier_action.php?action=add&id=<?php echo $produit['id']; ?>" class="btn-ajout-panier">
                                Ajouter au panier
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> EpsiTech</p>
        </div>
    </footer>

</body>
</html>