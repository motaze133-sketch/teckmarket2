<?php
require_once 'includes/header.php';
require_once 'config/db.php';

requireLogin();

$commande_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$database = new Database();
$db = $database->getConnection();

// Vérifier que la commande appartient à l'utilisateur
$query = "SELECT * FROM commandes WHERE id = :id AND user_id = :user_id";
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
?>

<div class="container" style="max-width: 600px; text-align: center; padding: 3rem 0;">
    <i class="fas fa-check-circle" style="font-size: 5rem; color: #28a745; margin-bottom: 1rem;"></i>
    
    <h2>Commande confirmée !</h2>
    <p>Merci pour votre achat. Votre commande a bien été enregistrée.</p>
    
    <div style="margin: 2rem 0; padding: 1rem; background-color: #f8f9fa; border-radius: 8px;">
        <p><strong>Numéro de commande :</strong> #<?php echo str_pad($commande['id'], 8, '0', STR_PAD_LEFT); ?></p>
        <p><strong>Montant total :</strong> <?php echo number_format($commande['montant_total'], 2); ?> €</p>
        <p><strong>Statut :</strong> <?php echo $commande['statut']; ?></p>
    </div>
    
    <div style="display: flex; gap: 1rem; justify-content: center;">
        <a href="facture.php?id=<?php echo $commande['id']; ?>" class="btn-submit" style="width: auto;">Voir la facture</a>
        <a href="index.php" class="btn-submit" style="background-color: #666666; width: auto;">Continuer mes achats</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>