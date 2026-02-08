<?php
// On inclut la config pour démarrer la session
require 'config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - EpsiTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body{
            display: flex;
            flex-direction: column;
        }
        main{
            flex: 1;
        }
        .login-container {
            width: 100%;
            max-width: 300px;
            margin: 4rem auto;
            padding: 2rem;
            background: #f8f4f7ff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .login-container h2 { text-align: center; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        .form-group input { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 0.75rem; background: #9d0c87ff; color: white; border: none; border-radius: 5px; font-size: 1rem; font-weight: bold; cursor: pointer; }
        .error-message { background: #dba1ceff; color: #721c24; padding: 1rem; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 1rem; text-align: center; }
        .login-link { text-align: center; margin-top: 1rem; }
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
                        <li><a href="#">Mon Compte</a></li>
                        <li><a href="logout.php">Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="login.php"><img src="conn.png" alt=""></a></li>
                        <li><a href="register.php"><img src="ins.png" alt=""></a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="login-container">
            <h2>Créer un compte</h2>
            
            <?php
            // Gestion des messages d'erreur
            if (isset($_GET['erreur'])) {
                if ($_GET['erreur'] == 'mdp_differents') {
                    echo '<div class="error-message">Les mots de passe ne correspondent pas.</div>';
                }
                if ($_GET['erreur'] == 'email_existe') {
                    echo '<div class="error-message">Cet email est déjà utilisé.</div>';
                }
            }
            ?>

            <form action="register_action.php" method="POST">
                <div class="form-group">
                    <label for="nom">Nom complet</label>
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
                    <label for="mot_de_passe_confirm">Confirmer le mot de passe</label>
                    <input type="password" id="mot_de_passe_confirm" name="mot_de_passe_confirm" required>
                </div>
                <button type="submit" class="btn-submit">S'inscrire</button>
            </form>

            <div class="login-link">
                <p>Déjà un compte ? <a href="login.php">Connectez-vous</a></p>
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