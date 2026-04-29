<?php
require_once 'includes/header.php';
require_once 'config/db.php';

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT * FROM produits WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit();
}

// Produits similaires
$similarQuery = "SELECT * FROM produits WHERE categorie = :categorie AND id != :id LIMIT 4";
$similarStmt = $db->prepare($similarQuery);
$similarStmt->execute([
    ':categorie' => $product['categorie'],
    ':id' => $id
]);
$similarProducts = $similarStmt->fetchAll();

// Message de succès après ajout au panier
$success_message = '';
if (isset($_SESSION['cart_message'])) {
    $success_message = $_SESSION['cart_message'];
    unset($_SESSION['cart_message']);
}
?>

<div class="product-detail">
    <div class="product-detail-image">
        <img src="<?php echo '/techmarket/assets/img/' . basename($product['image_url']); ?>" 
             alt="<?php echo htmlspecialchars($product['nom']); ?>"
             onerror="this.src='/techmarket/assets/img/placeholder.jpg'">
    </div>
    
    <div class="product-detail-info">
        <?php if ($product['badge']): ?>
            <span class="product-badge <?php echo $product['badge_type'] == 'new' ? 'badge-new' : 'badge-sale'; ?>" 
                  style="position: relative; display: inline-block;">
                <?php echo htmlspecialchars($product['badge']); ?>
            </span>
        <?php endif; ?>
        
        <h1><?php echo htmlspecialchars($product['nom']); ?></h1>
        
        <div class="product-detail-price">
            <span class="current"><?php echo number_format($product['prix'], 2); ?> €</span>
            <?php if ($product['ancien_prix']): ?>
                <span class="old"><?php echo number_format($product['ancien_prix'], 2); ?> €</span>
                <span style="color: #28a745;">Economisez <?php echo number_format($product['ancien_prix'] - $product['prix'], 2); ?> €</span>
            <?php endif; ?>
        </div>
        
        <p class="product-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        
        <div class="product-stock" style="margin: 1rem 0;">
            <?php if ($product['stock'] > 0): ?>
                <span class="stock-in"><i class="fas fa-check-circle"></i> En stock - <?php echo $product['stock']; ?> unités disponibles</span>
            <?php else: ?>
                <span class="stock-out"><i class="fas fa-times-circle"></i> Rupture de stock</span>
            <?php endif; ?>
        </div>
        
        <?php if ($product['stock'] > 0): ?>
            <form method="POST" action="panier.php">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <div class="quantity-selector">
                    <label for="quantite">Quantité :</label>
                    <input type="number" name="quantite" id="quantite" value="1" min="1" max="<?php echo $product['stock']; ?>">
                </div>
                
                <button type="submit" class="btn-checkout">
                    <i class="fas fa-shopping-cart"></i> Ajouter au panier
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($similarProducts)): ?>
<div class="container">
    <h2>Produits similaires</h2>
    <div class="products-grid" style="margin-top: 1rem;">
        <?php foreach ($similarProducts as $similar): ?>
            <div class="product-card">
                <a href="produit.php?id=<?php echo $similar['id']; ?>">
                    <img src="<?php echo '/techmarket/assets/img/' . basename($similar['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($similar['nom']); ?>"
                         class="product-image"
                         onerror="this.src='/techmarket/assets/img/placeholder.jpg'">
                </a>
                <div class="product-info">
                    <a href="produit.php?id=<?php echo $similar['id']; ?>" style="text-decoration: none; color: inherit;">
                        <h3 class="product-title"><?php echo htmlspecialchars($similar['nom']); ?></h3>
                    </a>
                    <div class="product-price">
                        <span class="current-price"><?php echo number_format($similar['prix'], 2); ?> €</span>
                    </div>
                    <form method="POST" action="panier.php">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $similar['id']; ?>">
                        <input type="hidden" name="quantite" value="1">
                        <button type="submit" class="btn-add-cart">Ajouter</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>