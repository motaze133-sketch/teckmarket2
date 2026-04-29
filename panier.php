<?php
require_once 'includes/header.php';
require_once 'config/db.php';

$database = new Database();
$db = $database->getConnection();

// Initialiser le panier si nécessaire
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Actions
$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);

switch ($action) {
    case 'add':
        $quantite = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 1;
        if ($product_id > 0 && $quantite > 0) {
            if (isset($_SESSION['panier'][$product_id])) {
                $_SESSION['panier'][$product_id]['quantite'] += $quantite;
            } else {
                $_SESSION['panier'][$product_id] = [
                    'id' => $product_id,
                    'quantite' => $quantite
                ];
            }
            $_SESSION['cart_message'] = "Produit ajouté au panier !";
        }
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
        break;
        
    case 'update':
        if (isset($_POST['quantites'])) {
            foreach ($_POST['quantites'] as $id => $quantite) {
                $id = (int)$id;
                $quantite = (int)$quantite;
                if ($quantite <= 0) {
                    unset($_SESSION['panier'][$id]);
                } else {
                    $_SESSION['panier'][$id]['quantite'] = $quantite;
                }
            }
        }
        header('Location: panier.php');
        exit();
        break;
        
    case 'remove':
        if ($product_id > 0 && isset($_SESSION['panier'][$product_id])) {
            unset($_SESSION['panier'][$product_id]);
        }
        header('Location: panier.php');
        exit();
        break;
        
    case 'clear':
        $_SESSION['panier'] = [];
        header('Location: panier.php');
        exit();
        break;
}

// Récupérer les produits du panier
$cart_items = [];
$total = 0;

if (!empty($_SESSION['panier'])) {
    $ids = array_keys($_SESSION['panier']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $query = "SELECT * FROM produits WHERE id IN ($placeholders)";
    $stmt = $db->prepare($query);
    $stmt->execute($ids);
    
    while ($product = $stmt->fetch()) {
        $quantite = $_SESSION['panier'][$product['id']]['quantite'];
        $cart_items[] = [
            'product' => $product,
            'quantite' => $quantite,
            'total' => $product['prix'] * $quantite
        ];
        $total += $product['prix'] * $quantite;
    }
}
?>

<div class="cart-container">
    <h2>Mon panier</h2>
    
    <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <p>Votre panier est vide</p>
            <a href="index.php" class="btn-submit" style="display: inline-block; width: auto;">Continuer vos achats</a>
        </div>
    <?php else: ?>
        <form method="POST" action="">
            <input type="hidden" name="action" value="update">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td>
                                <div class="cart-product">
                                    <img src="<?php echo '/techmarket/assets/img/' . basename($item['product']['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['product']['nom']); ?>"
                                         onerror="this.src='/techmarket/assets/img/placeholder.jpg'">
                                    <span><?php echo htmlspecialchars($item['product']['nom']); ?></span>
                                </div>
                            </td>
                            <td><?php echo number_format($item['product']['prix'], 2); ?> €</td>
                            <td>
                                <input type="number" 
                                       name="quantites[<?php echo $item['product']['id']; ?>]" 
                                       value="<?php echo $item['quantite']; ?>"
                                       min="1"
                                       max="<?php echo $item['product']['stock']; ?>"
                                       class="cart-quantity">
                            </td>
                            <td><?php echo number_format($item['total'], 2); ?> €</td>
                            <td>
                                <a href="panier.php?action=remove&id=<?php echo $item['product']['id']; ?>" 
                                   class="btn-remove"
                                   onclick="return confirm('Supprimer cet article ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </td>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div style="margin: 1rem 0; display: flex; gap: 1rem;">
                <button type="submit" class="btn-submit" style="width: auto;">Mettre à jour</button>
                <a href="panier.php?action=clear" class="btn-submit" style="background-color: #dc3545; width: auto; text-align: center; text-decoration: none;"
                   onclick="return confirm('Vider tout le panier ?')">Vider le panier</a>
            </div>
        </form>
        
        <div class="cart-summary">
            <div class="cart-total">
                Total TTC : <?php echo number_format($total, 2); ?> €
            </div>
            <?php if (isLoggedIn()): ?>
                <a href="checkout.php" class="btn-proceed">Valider la commande</a>
            <?php else: ?>
                <p style="margin-top: 1rem;">
                    <a href="auth/login.php">Connectez-vous</a> pour finaliser votre commande
                </p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>