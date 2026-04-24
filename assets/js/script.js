// Fonction de validation réutilisable sur les 2 formulaires
function validerFormulaire(idForm) {
    var form = document.getElementById(idForm);
    if (!form) return;

    form.addEventListener('submit', function(e) {
        var valide = true;

        // Récupérer les champs
        var nom = document.getElementById('nom');
        var prenom = document.getElementById('prenom');

        // Réinitialiser les messages d'erreur
        document.getElementById('error-nom').textContent = '';
        document.getElementById('error-prenom').textContent = '';

        // Vérifier le nom
        if (nom.value.trim() === '') {
            document.getElementById('error-nom').textContent = 'Le nom est obligatoire.';
            valide = false;
        }

        // Vérifier le prénom
        if (prenom.value.trim() === '') {
            document.getElementById('error-prenom').textContent = 'Le prénom est obligatoire.';
            valide = false;
        }

        // Bloquer l'envoi si invalide
        if (!valide) {
            e.preventDefault();
        }
    });
}

// Appliquer sur le formulaire d'ajout
validerFormulaire('form-ajout');

// Appliquer sur le formulaire de modification (sera utile en Partie 10)
validerFormulaire('form-modification');