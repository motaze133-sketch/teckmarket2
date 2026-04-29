<?php
require_once 'includes/header.php';
require_once 'config/db.php';

requireLogin();

$database = new Database();
$db = $database->getConnection();

// Vérifier que le panier n'est pas vide
if (empty($_SESSION['panier'])) {
    header('Location: panier.php');
    exit();
}

// Récupérer les produits du panier
$cart_items = [];
$total = 0;
$ids = array_keys($_SESSION['panier']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$query = "SELECT * FROM produits WHERE id IN ($placeholders)";
$stmt = $db->prepare($query);
$stmt->execute($ids);

while ($product = $stmt->fetch()) {
    $quantite = $_SESSION['panier'][$product['id']]['quantite'];
    if ($product['stock'] < $quantite) {
        header('Location: panier.php?error=stock');
        exit();
    }
    $cart_items[] = [
        'product' => $product,
        'quantite' => $quantite,
        'total' => $product['prix'] * $quantite
    ];
    $total += $product['prix'] * $quantite;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $adresse_facturation = trim($_POST['adresse_facturation']);
    $adresse_livraison = trim($_POST['adresse_livraison']);
    $mode_paiement = $_POST['mode_paiement'];
    
    if (empty($adresse_facturation) || empty($adresse_livraison)) {
        $error = "Veuillez remplir toutes les adresses.";
    } else {
        try {
            $db->beginTransaction();
            
            // Créer la commande
            $query = "INSERT INTO commandes (user_id, montant_total, adresse_facturation, adresse_livraison, mode_paiement) 
                      VALUES (:user_id, :montant_total, :adresse_facturation, :adresse_livraison, :mode_paiement)";
            $stmt = $db->prepare($query);
            $stmt->execute([
                ':user_id' => $_SESSION['user_id'],
                ':montant_total' => $total,
                ':adresse_facturation' => $adresse_facturation,
                ':adresse_livraison' => $adresse_livraison,
                ':mode_paiement' => $mode_paiement
            ]);
            
            $commande_id = $db->lastInsertId();
            
            // Ajouter les produits et mettre à jour les stocks
            foreach ($cart_items as $item) {
                // Ajouter à commande_produits
                $query = "INSERT INTO commande_produits (commande_id, produit_id, quantite, prix_unitaire) 
                          VALUES (:commande_id, :produit_id, :quantite, :prix_unitaire)";
                $stmt = $db->prepare($query);
                $stmt->execute([
                    ':commande_id' => $commande_id,
                    ':produit_id' => $item['product']['id'],
                    ':quantite' => $item['quantite'],
                    ':prix_unitaire' => $item['product']['prix']
                ]);
                
                // Mettre à jour le stock
                $newStock = $item['product']['stock'] - $item['quantite'];
                $query = "UPDATE produits SET stock = :stock WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->execute([
                    ':stock' => $newStock,
                    ':id' => $item['product']['id']
                ]);
            }
            
            $db->commit();
            
            // Vider le panier
            unset($_SESSION['panier']);
            
            // Rediriger vers la page de succès
            header('Location: commande_success.php?id=' . $commande_id);
            exit();
            
        } catch (Exception $e) {
            $db->rollBack();
            $error = "Erreur lors de la validation : " . $e->getMessage();
        }
    }
}
?>

<div class="container" style="max-width: 800px;">
    <h2>Validation de commande</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <div style="margin-bottom: 2rem;">
        <h3>Récapitulatif</h3>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['product']['nom']); ?></td>
                        <td><?php echo $item['quantite']; ?></td>
                        <td><?php echo number_format($item['product']['prix'], 2); ?> €</td>
                        <td><?php echo number_format($item['total'], 2); ?> €</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right;"><strong>Total</strong></td>
                    <td><strong><?php echo number_format($total, 2); ?> €</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Adresse de facturation</label>
            <textarea name="adresse_facturation" rows="3" required placeholder="Votre adresse complète"></textarea>
        </div>
        
        <div class="form-group">
            <label>Adresse de livraison</label>
            <textarea name="adresse_livraison" rows="3" required placeholder="Adresse de livraison"></textarea>
        </div>
        
        <div class="form-group">
            <label>Mode de paiement</label>
            <select name="mode_paiement" required>
                <option value="carte bancaire">Carte bancaire</option>
                <option value="paypal">PayPal</option>
                <option value="virement">Virement bancaire</option>
            </select>
        </div>
        
        <button type="submit" class="btn-submit">Confirmer la commande</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>