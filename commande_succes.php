<?php
require 'config.php'; // On a besoin de la session pour l'en-tête
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande confirmée - EpsiTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .succes-container {
            text-align: center;
            max-width: 600px;
            margin: 4rem auto;
            padding: 2rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .succes-container h2 {
            color: #28a745; /* Vert succès */
        }
    </style>
</head>
<body>
    
    <header>
        <div class="container">
            <h1><a href="index.php">EpsiTech</a></h1>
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
        <div class="succes-container">
            <h2>Merci pour votre commande !</h2>
            <p>Votre commande a été validée avec succès et est en cours de préparation.</p>
            <br>
            <a href="index.php" class="btn-ajout-panier">Retour à l'accueil</a>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> EpsiTech</p>
        </div>
    </footer>
</body>
</html>