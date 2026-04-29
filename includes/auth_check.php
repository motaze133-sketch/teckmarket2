<?php
// Vérification si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Vérification si l'utilisateur est admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Redirection si non connecté
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /techmarket/auth/login.php');
        exit();
    }
}

// Redirection si non admin
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: /techmarket/index.php');
        exit();
    }
}

// Obtenir le nombre d'articles dans le panier
function getCartCount() {
    if (!isset($_SESSION['panier'])) {
        return 0;
    }
    $count = 0;
    foreach ($_SESSION['panier'] as $item) {
        $count += $item['quantite'];
    }
    return $count;
}
?>