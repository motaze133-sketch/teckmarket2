<?php
require_once 'config/db.php';

session_start();

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $query = "INSERT INTO newsletter (email) VALUES (:email)";
        $stmt = $db->prepare($query);
        
        try {
            $stmt->execute([':email' => $email]);
            $_SESSION['newsletter_message'] = "Inscription réussie à la newsletter !";
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $_SESSION['newsletter_message'] = "Cet email est déjà inscrit.";
            } else {
                $_SESSION['newsletter_message'] = "Erreur lors de l'inscription.";
            }
        }
    } else {
        $_SESSION['newsletter_message'] = "Email invalide.";
    }
}

header('Location: ' . $_SERVER['HTTP_REFERER']);
exit();