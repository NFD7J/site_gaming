<?php

function verifierSaisieJeu($donnees) {
    $erreurs = [];

    // Vérifier le nom
    if (empty(trim($donnees['nom'] ?? ''))) {
        $erreurs['nom'] = "Le nom du jeu est obligatoire.";
    } elseif (strlen($donnees['nom']) < 3) {
        $erreurs['nom'] = "Le nom doit contenir au moins 3 caractères.";
    }

    // Vérifier description
    if (empty(trim($donnees['description'] ?? ''))) {
        $erreurs['description'] = "La description est obligatoire.";
    }

    // Vérifier la date
    if (empty($donnees['date_sortie'])) {
        $erreurs['date_sortie'] = "La date de sortie est obligatoire.";
    } elseif (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $donnees['date_sortie'])) {
        $erreurs['date_sortie'] = "Format de date invalide (attendu YYYY-MM-DD).";
    }

    // Vérifier URL image (facultatif mais si rempli → doit être valide)
    if (!empty($donnees['image'])) {
        if (!filter_var($donnees['image'], FILTER_VALIDATE_URL)) {
            $erreurs['image'] = "L'URL de l'image n'est pas valide.";
        }
    }

    return $erreurs;
}
