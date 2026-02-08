<?php
// On inclut la config (démarrage session + connexion BDD)
require 'config.php';

// Initialiser le panier s'il n'existe pas
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

$produits_panier = [];
$total_commande = 0;

// Si le panier n'est pas vide, on va chercher les infos des produits
if (!empty($_SESSION['panier'])) {
    
    // 1. On récupère les ID des produits (les clés du tableau)
    $ids = array_keys($_SESSION['panier']);
    
    // 2. On crée une chaîne de placeholders (?, ?, ?) pour la requête SQL
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    
    // 3. On prépare la requête pour trouver TOUS les produits dont l'ID est DANS notre liste
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    
    $produits_panier = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre Panier - EpsiTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
        html, body {
             height: 100%;
            margin: 0;
        }
        body{
            display: flex;
            flex-direction: column;
        }
        main{
            flex: 1;
        }
        .panier-container { max-width: 900px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; }
        .panier-table { width: 100%; border-collapse: collapse; }
        .panier-table th, .panier-table td { border-bottom: 1px solid #ddd; padding: 1rem; text-align: left; }
        .panier-table th { background-color: #f4f4f4; }
        .panier-table img { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; }
        .panier-total { text-align: right; font-size: 1.5rem; font-weight: bold; margin-top: 1.5rem; }
        .btn-vider { background: #dc3545; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; }
        .btn-commander { background: #28a745; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; }
        
    </style>
</head>
<body>

  <header>
        <div class="container">
            <div class="logo">
            <img src="ui.jpeg" alt=""></div>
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
                        <li><a href="logout.php"><img src="logout.png" alt=""></a></li>
                    <?php else: ?>
                        <li><a href="login.php"><img src="conn.png" alt=""></a></li>
                        <li><a href="register.php"><img src="ins.png" alt=""></a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="panier-container">
            <h2>Votre Panier</h2>

            <?php if (empty($produits_panier)): ?>
                
                <p>Votre panier est vide.</p>
                <a href="index.php" class="btn-ajout-panier">Continuer vos achats</a>

            <?php else: ?>
                
                <table class="panier-table">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Nom</th>
                            <th>Prix</th>
                            <th>Quantité</th>
                            <th>Sous-total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits_panier as $produit): ?>
                            <?php
                            // On récupère la quantité depuis la session
                            $quantite = $_SESSION['panier'][$produit['id']];
                            $sous_total = $produit['prix'] * $quantite;
                            $total_commande += $sous_total;
                            ?>
                            <tr>
                                <td><img src="<?php echo htmlspecialchars($produit['image_url']); ?>" alt=""></td>
                                <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                                <td><?php echo number_format($produit['prix'], 2, ',', ' '); ?> €</td>
                                <td><?php echo $quantite; ?></td>
                                <td><?php echo number_format($sous_total, 2, ',', ' '); ?> €</td>
                                <td>
                                    <a href="panier_action.php?action=remove&id=<?php echo $produit['id']; ?>" style="color:red; text-decoration:none;">
                                        Supprimer
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="panier-total">
                    Total : <?php echo number_format($total_commande, 2, ',', ' '); ?> €
                </div>
                
                <div class="btn-container" style="display: flex; text-align: right; margin-top: 2rem;white-space: nowrap;">
                    <a href="panier_action.php?action=clear" class="btn-vider">Vider le panier</a>
                    
                    <?php
                    // On vérifie si l'utilisateur est connecté
                    if (isset($_SESSION['user_id'])):
                    ?>
                        <a href="checkout_action.php" class="btn-commander" style="margin-left: 1rem;">Valider et Payer</a>
                    <?php
                    else:
                    ?>
                        <a href="login.php" class="btn-commander" style="margin-left: 1rem; background: #ffc107; color: #333;">
                            Connectez-vous pour commander
                        </a>
                    <?php
                    endif; ?>
                    
                </div>
                <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> EpsiTech</p>
        </div>
    </footer>

</body>
</html>