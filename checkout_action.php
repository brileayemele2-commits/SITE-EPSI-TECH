<?php
// --- BLOC POUR VOIR LES ERREURS ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// ---------------------------------

require 'config.php';

// --- SÉCURITÉ 1 : L'utilisateur doit être connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// --- SÉCURITÉ 2 : Le panier ne doit pas être vide
if (empty($_SESSION['panier'])) {
    header("Location: panier.php");
    exit();
}

// --- On récupère les infos nécessaires
$utilisateur_id = $_SESSION['user_id'];
$panier = $_SESSION['panier'];

try {
    // 3. Récupérer les VRAIS prix et stocks depuis la BDD
    $ids = array_keys($panier);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    
    $stmt = $pdo->prepare("SELECT id, prix, stock FROM produits WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    
    // On met les produits de la BDD dans un tableau facile à utiliser
    $produits_bdd = [];
    foreach ($stmt->fetchAll() as $produit) {
        $produits_bdd[$produit['id']] = $produit;
    }

    $total_commande = 0;

    // Début de la TRANSACTION : Si une étape échoue, on annule tout.
    $pdo->beginTransaction();

    // 4. Vérifier les stocks et calculer le total
    foreach ($panier as $produit_id => $quantite) {
        // Si le produit n'existe plus
        if (!isset($produits_bdd[$produit_id])) {
            throw new Exception("Un produit de votre panier (ID: $produit_id) n'existe plus.");
        }
        
        // Si le stock est insuffisant
        if ($produits_bdd[$produit_id]['stock'] < $quantite) {
            $nom_produit = $produits_bdd[$produit_id]['nom'];
            // On annule tout et on renvoie au panier avec une erreur
            $pdo->rollBack();
            header("Location: panier.php?erreur=stock&nom=" . urlencode($nom_produit));
            exit();
        }
        
        // Le stock est bon, on ajoute au total
        $total_commande += $produits_bdd[$produit_id]['prix'] * $quantite;
    }

    // 5. Créer la commande dans la table `commandes`
    $stmt_commande = $pdo->prepare(
        "INSERT INTO commandes (utilisateur_id, total, statut) VALUES (?, ?, 'En préparation')"
    );
    $stmt_commande->execute([$utilisateur_id, $total_commande]);
    
    // On récupère l'ID de la commande qu'on vient de créer
    $commande_id = $pdo->lastInsertId();

    // 6. Insérer chaque produit dans `details_commande` ET mettre à jour le stock
    $stmt_details = $pdo->prepare(
        "INSERT INTO details_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)"
    );
    $stmt_stock = $pdo->prepare(
        "UPDATE produits SET stock = stock - ? WHERE id = ?"
    );

    foreach ($panier as $produit_id => $quantite) {
        $prix_unitaire = $produits_bdd[$produit_id]['prix'];
        
        // Insérer le détail
        $stmt_details->execute([$commande_id, $produit_id, $quantite, $prix_unitaire]);
        
        // Mettre à jour le stock
        $stmt_stock->execute([$quantite, $produit_id]);
    }
    
    // 7. Si tout s'est bien passé, on valide la transaction
    $pdo->commit();
    
    // 8. Vider le panier
    unset($_SESSION['panier']);
    
    // 9. Rediriger vers une page de succès
    header("Location: commande_succes.php");
    exit();

} catch (Exception $e) {
    // En cas d'erreur (Exception ou PDOException), on annule tout
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // Affiche l'erreur pour le débogage
    die("Erreur lors de la commande : " . $e->getMessage() . " <br><a href='panier.php'>Retour au panier</a>");
}
?>