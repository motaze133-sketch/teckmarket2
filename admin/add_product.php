<?php
require_once '../includes/header.php';
require_once '../config/db.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = floatval($_POST['prix']);
    $ancien_prix = !empty($_POST['ancien_prix']) ? floatval($_POST['ancien_prix']) : null;
    $categorie = $_POST['categorie'];
    $stock = intval($_POST['stock']);
    $badge = !empty($_POST['badge']) ? $_POST['badge'] : null;
    $badge_type = !empty($_POST['badge_type']) ? $_POST['badge_type'] : null;
    
    // Upload image
    $image_url = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = '../assets/img/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image_url = 'assets/img/' . $new_filename;
            } else {
                $error = "Erreur lors de l'upload de l'image";
            }
        } else {
            $error = "Format d'image non autorisé (JPG, PNG, GIF, WEBP)";
        }
    } else {
        $error = "Veuillez sélectionner une image";
    }
    
    if (empty($error) && $image_url) {
        $query = "INSERT INTO produits (nom, description, prix, ancien_prix, badge, badge_type, image_url, categorie, stock) 
                  VALUES (:nom, :description, :prix, :ancien_prix, :badge, :badge_type, :image_url, :categorie, :stock)";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([
            ':nom' => $nom,
            ':description' => $description,
            ':prix' => $prix,
            ':ancien_prix' => $ancien_prix,
            ':badge' => $badge,
            ':badge_type' => $badge_type,
            ':image_url' => $image_url,
            ':categorie' => $categorie,
            ':stock' => $stock
        ])) {
            $success = "Produit ajouté avec succès !";
            header('refresh:2;url=dashboard.php');
        } else {
            $error = "Erreur lors de l'ajout";
        }
    }
}
?>

<div class="admin-container" style="max-width: 600px;">
    <h2>Ajouter un produit</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nom du produit</label>
            <input type="text" name="nom" required>
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" required></textarea>
        </div>
        
        <div class="form-group">
            <label>Prix (€)</label>
            <input type="number" step="0.01" name="prix" required>
        </div>
        
        <div class="form-group">
            <label>Ancien prix (€)</label>
            <input type="number" step="0.01" name="ancien_prix">
        </div>
        
        <div class="form-group">
            <label>Catégorie</label>
            <select name="categorie" required>
                <option value="smartphone">Smartphone</option>
                <option value="gaming">Gaming</option>
                <option value="composant">Composant</option>
                <option value="ecran">Écran</option>
                <option value="mobilite">Mobilité</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Stock</label>
            <input type="number" name="stock" required>
        </div>
        
        <div class="form-group">
            <label>Badge (optionnel)</label>
            <input type="text" name="badge" placeholder="Ex: Nouveau, -20%">
        </div>
        
        <div class="form-group">
            <label>Type de badge</label>
            <select name="badge_type">
                <option value="">Aucun</option>
                <option value="new">Nouveau</option>
                <option value="sale">Promotion</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Image du produit</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        
        <button type="submit" class="btn-submit">Ajouter</button>
        <a href="dashboard.php" class="btn-submit" style="background-color: #666; text-align: center; text-decoration: none; display: inline-block; margin-top: 1rem;">Annuler</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>