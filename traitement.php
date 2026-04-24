<?php
require_once 'connexion.php';

// Vérifier que le formulaire a bien été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Récupérer les données envoyées
    $nom       = trim($_POST['nom']);
    $prenom    = trim($_POST['prenom']);
    $filiere_id = $_POST['filiere_id'];

    // 2. Vérification simple côté PHP (sécurité en plus du JS)
    if ($nom === '' || $prenom === '' || $filiere_id === '') {
        die("Erreur : tous les champs sont obligatoires.");
    }

    // 3. Insérer avec une requête préparée (sécurisée)
    $stmt = $pdo->prepare("
        INSERT INTO etudiants (nom, prenom, filiere_id)
        VALUES (:nom, :prenom, :filiere_id)
    ");

    $stmt->execute([
        ':nom'        => $nom,
        ':prenom'     => $prenom,
        ':filiere_id' => $filiere_id
    ]);

    // 4. Rediriger vers la page principale
    header('Location: index.php');
    exit;

} else {
    // Accès direct interdit
    header('Location: index.php');
    exit;
}
?>