<?php
require_once 'connexion.php';

// Récupérer les filières pour la liste déroulante
$stmt = $pdo->query("SELECT * FROM filieres ORDER BY nom");
$filieres = $stmt->fetchAll();

// Récupérer les étudiants avec leur filière (jointure)
$stmt2 = $pdo->query("
    SELECT etudiants.id, etudiants.nom, etudiants.prenom, filieres.nom AS filiere
    FROM etudiants
    JOIN filieres ON etudiants.filiere_id = filieres.id
    ORDER BY etudiants.nom
");
$etudiants = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- FORMULAIRE D'AJOUT -->
    <div class="container">
        <h1>Ajouter un étudiant</h1>
        <form action="traitement.php" method="POST" id="form-ajout">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" placeholder="Ex: Dupont">
                <span class="error" id="error-nom"></span>
            </div>
            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" placeholder="Ex: Jean">
                <span class="error" id="error-prenom"></span>
            </div>
            <div class="form-group">
                <label for="filiere">Filière</label>
                <select id="filiere" name="filiere_id">
                    <option value="">-- Choisir une filière --</option>
                    <?php foreach ($filieres as $filiere): ?>
                        <option value="<?= $filiere['id'] ?>">
                            <?= htmlspecialchars($filiere['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
    </div>

    <!-- TABLEAU DES ÉTUDIANTS -->
    <div class="table-container">
        <h2>Liste des étudiants</h2>

        <?php if (count($etudiants) === 0): ?>
            <p style="text-align:center; color:#999;">Aucun étudiant enregistré pour l'instant.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Filière</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($etudiants as $etudiant): ?>
                        <tr>
                            <td><?= htmlspecialchars($etudiant['nom']) ?></td>
                            <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
                            <td><?= htmlspecialchars($etudiant['filiere']) ?></td>
                            <td>
                                <a href="update.php?id=<?= $etudiant['id'] ?>" class="btn btn-warning">Modifier</a>
                                <a href="delete.php?id=<?= $etudiant['id'] ?>" class="btn btn-danger"onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')">Supprimer
</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>