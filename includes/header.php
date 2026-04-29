<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth_check.php';

$cart_count = getCartCount();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechMarket - Équipements informatiques</title>
    <link rel="stylesheet" href="/techmarket/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="logo">
                    <a href="/techmarket/index.php">TechMarket</a>
                </div>
                
                <div class="nav-links">
                    <a href="/techmarket/index.php">Accueil</a>
                    <a href="/techmarket/index.php?categorie=smartphone">Smartphones</a>
                    <a href="/techmarket/index.php?categorie=gaming">Gaming</a>
                    <a href="/techmarket/index.php?categorie=composant">Composants</a>
                    <a href="/techmarket/index.php?categorie=ecran">Écrans</a>
                </div>
                
                <div class="nav-icons">
                    <a href="/techmarket/panier.php" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo $cart_count; ?></span>
                    </a>
                    
                    <?php if (isLoggedIn()): ?>
                        <div class="user-menu">
                            <span class="user-name">
                                <i class="fas fa-user"></i>
                                <?php echo htmlspecialchars($_SESSION['user_nom']); ?>
                            </span>
                            <?php if (isAdmin()): ?>
                                <a href="/techmarket/admin/dashboard.php" class="admin-link">Admin</a>
                            <?php endif; ?>
                            <a href="/techmarket/auth/logout.php" class="logout-link">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="/techmarket/auth/login.php" class="login-btn">Connexion</a>
                        <a href="/techmarket/auth/register.php" class="register-btn">Inscription</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>
    <main class="main-content">