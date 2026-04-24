<?php
require_once 'connexion.php';

// Vérifier que l'id est bien passé dans l'URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// -----------------------------------------------
// CAS 1 : Traitement de la modification (POST)
// -----------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom        = trim($_POST['nom']);
    $prenom     = trim($_POST['prenom']);
    $filiere_id = $_POST['filiere_id'];

    // Vérification côté PHP
    if ($nom === '' || $prenom === '' || $filiere_id === '') {
        die("Erreur : tous les champs sont obligatoires.");
    }

    // Mettre à jour avec une requête préparée
    $stmt = $pdo->prepare("
        UPDATE etudiants
        SET nom = :nom, prenom = :prenom, filiere_id = :filiere_id
        WHERE id = :id
    ");

    $stmt->execute([
        ':nom'        => $nom,
        ':prenom'     => $prenom,
        ':filiere_id' => $filiere_id,
        ':id'         => $id
    ]);

    header('Location: index.php');
    exit;
}

// -----------------------------------------------
// CAS 2 : Affichage du formulaire pré-rempli (GET)
// -----------------------------------------------

// Récupérer les infos de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = :id");
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch();

// Si l'étudiant n'existe pas
if (!$etudiant) {
    header('Location: index.php');
    exit;
}

// Récupérer toutes les filières
$stmt2 = $pdo->query("SELECT * FROM filieres ORDER BY nom");
$filieres = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un étudiant</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="container">
        <h1>Modifier un étudiant</h1>

        <form action="update.php?id=<?= $id ?>" method="POST" id="form-modification">

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom"
                       value="<?= htmlspecialchars($etudiant['nom']) ?>">
                <span class="error" id="error-nom"></span>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom"
                       value="<?= htmlspecialchars($etudiant['prenom']) ?>">
                <span class="error" id="error-prenom"></span>
            </div>

            <div class="form-group">
                <label for="filiere">Filière</label>
                <select id="filiere" name="filiere_id">
                    <option value="">-- Choisir une filière --</option>
                    <?php foreach ($filieres as $filiere): ?>
                        <option value="<?= $filiere['id'] ?>"
                            <?= $filiere['id'] == $etudiant['filiere_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($filiere['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="index.php" class="btn btn-danger" style="margin-top:10px; display:block; text-align:center;">
                Annuler
            </a>

        </form>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>