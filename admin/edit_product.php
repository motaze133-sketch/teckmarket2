<?php
require_once '../includes/header.php';
require_once '../config/db.php';

requireAdmin();

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT * FROM produits WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: dashboard.php');
    exit();
}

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
    
    $image_url = $product['image_url'];
    
    // Upload nouvelle image
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = '../assets/img/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Supprimer ancienne image
                if (file_exists('../' . $product['image_url'])) {
                    unlink('../' . $product['image_url']);
                }
                $image_url = 'assets/img/' . $new_filename;
            } else {
                $error = "Erreur upload image";
            }
        } else {
            $error = "Format image non autorisé";
        }
    }
    
    if (empty($error)) {
        $query = "UPDATE produits SET 
                  nom = :nom, description = :description, prix = :prix, 
                  ancien_prix = :ancien_prix, badge = :badge, badge_type = :badge_type,
                  image_url = :image_url, categorie = :categorie, stock = :stock 
                  WHERE id = :id";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([
            ':id' => $id,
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
            $success = "Produit modifié !";
            header('refresh:2;url=dashboard.php');
        } else {
            $error = "Erreur modification";
        }
    }
}
?>

<div class="admin-container" style="max-width: 600px;">
    <h2>Modifier le produit</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" value="<?php echo htmlspecialchars($product['nom']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" required><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Prix</label>
            <input type="number" step="0.01" name="prix" value="<?php echo $product['prix']; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Ancien prix</label>
            <input type="number" step="0.01" name="ancien_prix" value="<?php echo $product['ancien_prix']; ?>">
        </div>
        
        <div class="form-group">
            <label>Catégorie</label>
            <select name="categorie" required>
                <option value="smartphone" <?php echo $product['categorie'] == 'smartphone' ? 'selected' : ''; ?>>Smartphone</option>
                <option value="gaming" <?php echo $product['categorie'] == 'gaming' ? 'selected' : ''; ?>>Gaming</option>
                <option value="composant" <?php echo $product['categorie'] == 'composant' ? 'selected' : ''; ?>>Composant</option>
                <option value="ecran" <?php echo $product['categorie'] == 'ecran' ? 'selected' : ''; ?>>Écran</option>
                <option value="mobilite" <?php echo $product['categorie'] == 'mobilite' ? 'selected' : ''; ?>>Mobilité</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Stock</label>
            <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Badge</label>
            <input type="text" name="badge" value="<?php echo htmlspecialchars($product['badge']); ?>">
        </div>
        
        <div class="form-group">
            <label>Type badge</label>
            <select name="badge_type">
                <option value="">Aucun</option>
                <option value="new" <?php echo $product['badge_type'] == 'new' ? 'selected' : ''; ?>>Nouveau</option>
                <option value="sale" <?php echo $product['badge_type'] == 'sale' ? 'selected' : ''; ?>>Promotion</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Image actuelle</label>
            <img src="/techmarket/<?php echo $product['image_url']; ?>" style="max-width: 150px;">
            <input type="file" name="image" accept="image/*">
            <small>Laissez vide pour garder l'image actuelle</small>
        </div>
        
        <button type="submit" class="btn-submit">Mettre à jour</button>
        <a href="dashboard.php" class="btn-submit" style="background-color: #666; text-decoration: none; display: inline-block;">Annuler</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>