<?php
require_once '../config/db.php';

session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header('Location: /techmarket/index.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Récupérer l'image
$stmt = $db->prepare("SELECT image_url FROM produits WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if ($product) {
    // Supprimer l'image
    if (file_exists('../' . $product['image_url'])) {
        unlink('../' . $product['image_url']);
    }
    
    // Supprimer le produit
    $stmt = $db->prepare("DELETE FROM produits WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header('Location: dashboard.php');
exit();