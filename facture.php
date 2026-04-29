<?php
require_once 'includes/header.php';
require_once 'config/db.php';

requireLogin();

$commande_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$database = new Database();
$db = $database->getConnection();

// Récupérer la commande
$query = "SELECT c.*, u.nom, u.email 
          FROM commandes c 
          JOIN utilisateurs u ON c.user_id = u.id 
          WHERE c.id = :id AND c.user_id = :user_id";
$stmt = $db->prepare($query);
$stmt->execute([
    ':id' => $commande_id,
    ':user_id' => $_SESSION['user_id']
]);
$commande = $stmt->fetch();

if (!$commande) {
    header('Location: index.php');
    exit();
}

// Récupérer les produits
$query = "SELECT cp.*, p.nom 
          FROM commande_produits cp 
          JOIN produits p ON cp.produit_id = p.id 
          WHERE cp.commande_id = :commande_id";
$stmt = $db->prepare($query);
$stmt->execute([':commande_id' => $commande_id]);
$produits = $stmt->fetchAll();
?>

<style>
    @media print {
        .no-print { display: none; }
        .facture-container { margin: 0; padding: 0; }
    }
    .facture-container {
        max-width: 800px;
        margin: 2rem auto;
        background: white;
    }
    .facture-header {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #000;
    }
    .facture-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
        padding: 1rem;
        background: #f8f9fa;
    }
    .facture-table {
        width: 100%;
        border-collapse: collapse;
        margin: 1rem 0;
    }
    .facture-table th, .facture-table td {
        padding: 0.75rem;
        border: 1px solid #e0e0e0;
        text-align: left;
    }
    .facture-table th {
        background: #f5f5f5;
    }
    .facture-total {
        text-align: right;
        padding: 1rem;
        border-top: 2px solid #e0e0e0;
    }
    .btn-print {
        margin-top: 2rem;
        text-align: center;
    }
</style>

<div class="facture-container">
    <div class="facture-header">
        <h1>TechMarket</h1>
        <p>Facture n° <?php echo str_pad($commande['id'], 8, '0', STR_PAD_LEFT); ?></p>
        <p>Date : <?php echo date('d/m/Y H:i', strtotime($commande['date_commande'])); ?></p>
    </div>
    
    <div class="facture-info">
        <div>
            <h4>Client</h4>
            <p><strong><?php echo htmlspecialchars($commande['nom']); ?></strong></p>
            <p><?php echo nl2br(htmlspecialchars($commande['adresse_facturation'])); ?></p>
            <p>Email : <?php echo htmlspecialchars($commande['email']); ?></p>
        </div>
        <div>
            <h4>Livraison</h4>
            <p><?php echo nl2br(htmlspecialchars($commande['adresse_livraison'])); ?></p>
            <p><strong>Mode de paiement :</strong> <?php echo htmlspecialchars($commande['mode_paiement']); ?></p>
            <p><strong>Statut :</strong> <?php echo htmlspecialchars($commande['statut']); ?></p>
        </div>
    </div>
    
    <table class="facture-table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                    <td><?php echo $produit['quantite']; ?></td>
                    <td><?php echo number_format($produit['prix_unitaire'], 2); ?> €</td>
                    <td><?php echo number_format($produit['prix_unitaire'] * $produit['quantite'], 2); ?> €</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="facture-total">
        <h3>Total TTC : <?php echo number_format($commande['montant_total'], 2); ?> €</h3>
    </div>
    
    <div class="btn-print no-print">
        <button onclick="window.print()" class="btn-submit" style="width: auto;">
            <i class="fas fa-print"></i> Imprimer
        </button>
        <a href="index.php" class="btn-submit" style="background-color: #666666; width: auto; text-decoration: none;">
            Retour
        </a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>