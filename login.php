<?php
// On inclut la config pour démarrer la session
require 'config.php';

// Si l'utilisateur est déjà connecté, on le redirige
if (isset($_SESSION['user_id'])) {
    // Si c'est un admin, on l'envoie vers le tableau de bord
    if ($_SESSION['user_role'] == 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        // Si c'est un client, on l'envoie vers l'accueil
        header("Location: index.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - EpsiTech</title>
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
        .login-container {
            width: 100%;
            max-width: 300px;
            margin: 4rem auto;
            padding: 2rem;
            background: #f8f4f7ff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box; /* Important pour le padding */
        }
        .btn-submit {
            width: 100%;
            padding: 0.75rem;
            background:   #9d0c87ff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        /* --- STYLE AJOUTÉ --- */
        .message-succes {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin-bottom: 1rem;
            text-align: center;
        }
        /* --- STYLE AJOUTÉ --- */
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }
       
            
        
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
                        <li><a href="logout.php"><img src="lougout.png" alt=""></a></li>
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
            <h2>Connexion</h2>
            
            <?php
            // Si le script de traitement nous redirige avec une erreur
            if (isset($_GET['erreur']) && $_GET['erreur'] == 'identifiants') {
                echo '<div class="error-message">Email ou mot de passe incorrect.</div>';
            }
            
            // --- BLOC PHP AJOUTÉ ---
            // Si on vient de la page d'inscription
            if (isset($_GET['succes']) && $_GET['succes'] == 'inscription') {
                echo '<div class="message-succes">Inscription réussie ! Vous pouvez maintenant vous connecter.</div>';
            }
            // --- FIN DU BLOC AJOUTÉ ---
            ?>

            <form action="login_action.php" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                </div>
                <button type="submit" class="btn-submit">Se connecter</button>
            </form>
            
            <div class="register-link">
                <p>Pas encore de compte ? <a href="register.php">Inscrivez-vous</a></p>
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