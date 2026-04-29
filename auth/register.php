<?php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header('Location: /techmarket/index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($nom) || empty($email) || empty($mot_de_passe)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalide.";
    } elseif ($mot_de_passe != $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($mot_de_passe) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        // Vérifier si l'email existe
        $checkQuery = "SELECT id FROM utilisateurs WHERE email = :email";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->execute([':email' => $email]);
        
        if ($checkStmt->fetch()) {
            $error = "Cet email est déjà utilisé.";
        } else {
            $hashed_password = password_hash($mot_de_passe, PASSWORD_BCRYPT);
            
            $query = "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (:nom, :email, :mot_de_passe)";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':mot_de_passe' => $hashed_password
            ])) {
                $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                header('refresh:2;url=login.php');
            } else {
                $error = "Erreur lors de l'inscription.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - TechMarket</title>
    <link rel="stylesheet" href="/techmarket/assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Inscription</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="nom" required value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" required>
            </div>
            
            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="confirm_password" required>
            </div>
            
            <button type="submit" class="btn-submit">S'inscrire</button>
        </form>
        
        <div class="auth-link">
            Déjà inscrit ? <a href="login.php">Connectez-vous</a>
        </div>
    </div>
</body>
</html>