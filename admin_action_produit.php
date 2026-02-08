<?php
require 'config.php';

// --- SÉCURITÉ ADMIN ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    die("Accès non autorisé.");
}

// ==========================================================
// CAS 1 : AJOUTER UN PRODUIT (POST)
// ==========================================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'ajouter') {

    // ... (Tout le code pour 'ajouter' que nous avons déjà fait)
    $nom = trim($_POST['nom']);
    $categorie_id = trim($_POST['categorie_id']);
    $prix = trim($_POST['prix']);
    $stock = trim($_POST['stock']);
    $description = trim($_POST['description']);
    $dossier_upload = __DIR__ . 'images';
    $chemin_destination = $dossier_upload . $nouveau_nom_image;


    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image'];
        $image_tmp_nom = $image['tmp_name'];
        $image_ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        $extensions_autorisees = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($image_ext, $extensions_autorisees)) {
            $nouveau_nom_image = uniqid('', true) . '.' . $image_ext;
            $dossier_upload = 'images/'; 
            $chemin_destination = $dossier_upload . $nouveau_nom_image;
            
            if (!move_uploaded_file($image_tmp_nom, $chemin_destination)) {
                die("Erreur : Échec lors du déplacement du fichier.");
            }
        } else { die("Erreur : Type de fichier non autorisé."); }
    } else {
        die("Erreur : Vous devez uploader une image pour un nouveau produit.");
    }
    
    try {
        $stmt = $pdo->prepare(
            "INSERT INTO produits (nom, categorie_id, prix, stock, description, image_url) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$nom, $categorie_id, $prix, $stock, $description, $chemin_destination]);
        
        // --- CORRECTION 1 ---
        header("Location: admin_dashboard.php?succes=ajout_produit");
        exit();
        
    } catch (PDOException $e) { die("Erreur BDD : " . $e->getMessage()); }
}

// ==========================================================
// CAS 2 : MODIFIER UN PRODUIT (POST)
// ==========================================================
elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'modifier') {
    
    // 1. Récupérer les données
    $produit_id = intval($_POST['produit_id']);
    $nom = trim($_POST['nom']);
    $categorie_id = trim($_POST['categorie_id']);
    $prix = trim($_POST['prix']);
    $stock = trim($_POST['stock']);
    $description = trim($_POST['description']);
    
    try {
        // 2. Récupérer l'ancien chemin de l'image
        $stmt_old_img = $pdo->prepare("SELECT image_url FROM produits WHERE id = ?");
        $stmt_old_img->execute([$produit_id]);
        $ancien_chemin_image = $stmt_old_img->fetchColumn();

        $chemin_destination = $ancien_chemin_image; // Par défaut, on garde l'ancienne image

        // 3. Vérifier si une NOUVELLE image a été envoyée
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            
            // On uploade la nouvelle image (même logique que pour 'ajouter')
            $image = $_FILES['image'];
            $image_tmp_nom = $image['tmp_name'];
            $image_ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
            $extensions_autorisees = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($image_ext, $extensions_autorisees)) {
                $nouveau_nom_image = uniqid('', true) . '.' . $image_ext;
                $dossier_upload = 'images/'; 
                $chemin_destination = $dossier_upload . $nouveau_nom_image;
                
                if (move_uploaded_file($image_tmp_nom, $chemin_destination)) {
                    // Upload réussi, on supprime l'ancienne image
                    if ($ancien_chemin_image && file_exists($ancien_chemin_image)) {
                        unlink($ancien_chemin_image);
                    }
                }
            }
        }
        
        // 4. Mettre à jour la BDD avec les nouvelles infos
        $stmt_update = $pdo->prepare(
            "UPDATE produits SET 
                nom = ?, 
                categorie_id = ?, 
                prix = ?, 
                stock = ?, 
                description = ?, 
                image_url = ? 
             WHERE id = ?"
        );
        $stmt_update->execute([
            $nom, 
            $categorie_id, 
            $prix, 
            $stock, 
            $description, 
            $chemin_destination, 
            $produit_id
        ]);

        // 5. Rediriger vers le tableau de bord
        // --- CORRECTION 2 ---
        header("Location: admin_dashboard.php?succes=modification_produit");
        exit();
        
    } catch (PDOException $e) { die("Erreur BDD : " . $e->getMessage()); }
}

// ==========================================================
// CAS 3 : SUPPRIMER UN PRODUIT (GET)
// ==========================================================
elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['action']) && $_GET['action'] == 'supprimer') {

    // ... (Tout le code pour 'supprimer' que nous avons déjà fait) ...
    $produit_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($produit_id > 0) {
        try {
            $stmt_select = $pdo->prepare("SELECT image_url FROM produits WHERE id = ?");
            $stmt_select->execute([$produit_id]);
            $produit = $stmt_select->fetch();
            
            if ($produit && !empty($produit['image_url']) && file_exists($produit['image_url'])) {
                unlink($produit['image_url']);
            }
            
            $stmt_delete = $pdo->prepare("DELETE FROM produits WHERE id = ?");
            $stmt_delete->execute([$produit_id]);
            
            // --- CORRECTION 3 ---
            header("Location: admin_dashboard.php?succes=suppression_produit");
            exit();
        } catch (PDOException $e) { die("Erreur BDD : " . $e->getMessage()); }
    }
}

// Si aucune action ne correspond
else {
    header("Location: admin_dashboard.php");
    exit();
}
?>