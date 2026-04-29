<?php
require_once 'includes/header.php';
require_once 'config/db.php';

$database = new Database();
$db = $database->getConnection();

// Filtres
$categorie = isset($_GET['categorie']) ? $_GET['categorie'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

// Construction de la requête
$where = "1=1";
$params = [];

if ($categorie) {
    $where .= " AND categorie = :categorie";
    $params[':categorie'] = $categorie;
}

if ($search) {
    $where .= " AND (nom LIKE :search OR description LIKE :search)";
    $params[':search'] = "%$search%";
}

// Total des produits
$countQuery = "SELECT COUNT(*) as total FROM produits WHERE $where";
$countStmt = $db->prepare($countQuery);
foreach ($params as $key => $value) {
    $countStmt->bindValue($key, $value);
}
$countStmt->execute();
$totalProducts = $countStmt->fetch()['total'];
$totalPages = ceil($totalProducts / $limit);

// Récupération des produits
$query = "SELECT * FROM produits WHERE $where ORDER BY date_creation DESC LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($query);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
?>

<div class="hero">
    <h1>TechMarket</h1>
    <p>Votre destination n°1 pour l'équipement high-tech</p>
</div>

<div class="container">
    <div class="products-header">
        <h2>Nos produits</h2>
        <form method="GET" action="" class="search-form">
            <input type="hidden" name="categorie" value="<?php echo htmlspecialchars($categorie); ?>">
            <input type="text" name="search" placeholder="Rechercher un produit..." 
                   value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>
    
    <div class="products-grid">
        <?php if (empty($products)): ?>
            <div class="alert alert-info">Aucun produit trouvé.</div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <?php if ($product['badge']): ?>
                        <div class="product-badge <?php echo $product['badge_type'] == 'new' ? 'badge-new' : 'badge-sale'; ?>">
                            <?php echo htmlspecialchars($product['badge']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <a href="produit.php?id=<?php echo $product['id']; ?>">
                        <img src="<?php echo '/techmarket/assets/img/' . basename($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['nom']); ?>"
                             class="product-image"
                             onerror="this.src='/techmarket/assets/img/placeholder.jpg'">
                    </a>
                    
                    <div class="product-info">
                        <a href="produit.php?id=<?php echo $product['id']; ?>" 
                           style="text-decoration: none; color: inherit;">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['nom']); ?></h3>
                        </a>
                        <p class="product-description">
                            <?php echo substr(htmlspecialchars($product['description']), 0, 80); ?>...
                        </p>
                        
                        <div class="product-price">
                            <span class="current-price"><?php echo number_format($product['prix'], 2); ?> €</span>
                            <?php if ($product['ancien_prix']): ?>
                                <span class="old-price"><?php echo number_format($product['ancien_prix'], 2); ?> €</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-stock">
                            <?php if ($product['stock'] > 0): ?>
                                <span class="stock-in"><i class="fas fa-check-circle"></i> En stock (<?php echo $product['stock']; ?>)</span>
                            <?php else: ?>
                                <span class="stock-out"><i class="fas fa-times-circle"></i> Rupture de stock</span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($product['stock'] > 0): ?>
                            <form method="POST" action="panier.php">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantite" value="1">
                                <button type="submit" class="btn-add-cart">
                                    <i class="fas fa-shopping-cart"></i> Ajouter au panier
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="btn-add-cart disabled" disabled>
                                <i class="fas fa-shopping-cart"></i> Indisponible
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="current"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?>&categorie=<?php echo urlencode($categorie); ?>&search=<?php echo urlencode($search); ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>