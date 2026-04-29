<?php
require_once '../includes/header.php';
require_once '../config/db.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

// Stats
$stats = [];

// Nombre de produits
$stmt = $db->query("SELECT COUNT(*) as total FROM produits");
$stats['produits'] = $stmt->fetch()['total'];

// Nombre de commandes
$stmt = $db->query("SELECT COUNT(*) as total FROM commandes");
$stats['commandes'] = $stmt->fetch()['total'];

// Nombre d'utilisateurs
$stmt = $db->query("SELECT COUNT(*) as total FROM utilisateurs");
$stats['utilisateurs'] = $stmt->fetch()['total'];

// Chiffre d'affaires
$stmt = $db->query("SELECT SUM(montant_total) as total FROM commandes WHERE statut != 'annulee'");
$stats['ca'] = $stmt->fetch()['total'] ?? 0;

// Dernières commandes
$stmt = $db->query("SELECT c.*, u.nom FROM commandes c JOIN utilisateurs u ON c.user_id = u.id ORDER BY c.date_commande DESC LIMIT 10");
$recent_orders = $stmt->fetchAll();
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Tableau de bord administrateur</h1>
        <a href="add_product.php" class="btn-add"><i class="fas fa-plus"></i> Ajouter un produit</a>
    </div>
    
    <div class="admin-stats">
        <div class="stat-card">
            <h3>Produits</h3>
            <div class="number"><?php echo $stats['produits']; ?></div>
        </div>
        <div class="stat-card">
            <h3>Commandes</h3>
            <div class="number"><?php echo $stats['commandes']; ?></div>
        </div>
        <div class="stat-card">
            <h3>Utilisateurs</h3>
            <div class="number"><?php echo $stats['utilisateurs']; ?></div>
        </div>
        <div class="stat-card">
            <h3>Chiffre d'affaires</h3>
            <div class="number"><?php echo number_format($stats['ca'], 2); ?> €</div>
        </div>
    </div>
    
    <h2>Produits</h2>
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $db->query("SELECT * FROM produits ORDER BY id DESC LIMIT 10");
                while ($product = $stmt->fetch()):
                ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td>
                            <img src="/techmarket/assets/img/<?php echo basename($product['image_url']); ?>" 
                                 style="width: 50px; height: 50px; object-fit: cover;"
                        </td>
                        <td><?php echo htmlspecialchars($product['nom']); ?></td>
                        <td><?php echo number_format($product['prix'], 2); ?> FCFA</td>
                        <td><?php echo $product['stock']; ?></td>
                        <td><?php echo $product['categorie']; ?></td>
                        <td>
                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="delete_product.php?id=<?php echo $product['id']; ?>" 
                               class="btn-delete"
                               onclick="return confirm('Supprimer ce produit ?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    
    <h2 style="margin-top: 2rem;">Dernières commandes</h2>
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>N° commande</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td>#<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo htmlspecialchars($order['nom']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($order['date_commande'])); ?></td>
                        <td><?php echo number_format($order['montant_total'], 2); ?> €</td>
                        <td><?php echo $order['statut']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>