<?php
require_once 'connexion.php';

// Vérifier que l'id est bien passé dans l'URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = $_GET['id'];

    // Supprimer l'étudiant avec une requête préparée
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = :id");
    $stmt->execute([':id' => $id]);

    // Rediriger vers la page principale
    header('Location: index.php');
    exit;

} else {
    // ID manquant ou invalide
    header('Location: index.php');
    exit;
}
?>