<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
exigerConnexion();

$utilisateur = utilisateurConnecte();
$erreurs = [];
$nom = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJetonFormulaire();
    $nomSaisi = $_POST['nom'] ?? '';

    if (!is_string($nomSaisi)) {
        $erreurs[] = 'Veuillez saisir un nom de liste valide.';
    } else {
        $nom = trim($nomSaisi);

        if ($nom === '') {
            $erreurs[] = 'Le nom de la liste est obligatoire.';
        } elseif (longueurTexte($nom) > 100) {
            $erreurs[] = 'Le nom de la liste ne doit pas dépasser 100 caractères.';
        }
    }

    if ($erreurs === []) {
        try {
            $listeId = ajouterListe($pdo, $nom, $utilisateur['id']);
            ajouterMessage('Liste créée.');
            rediriger('liste.php?id=' . $listeId);
        } catch (PDOException $exception) {
            error_log('Création de liste impossible : ' . $exception->getMessage());
            $erreurs[] = 'La création de la liste est temporairement impossible.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
        <h1>Créer une liste</h1>
        <p><a href="mes-listes.php">Retour à mes listes</a></p>
        <?php if ($erreurs !== []): ?>
            <ul class="form-errors" role="alert">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form class="form-card" action="creer-liste.php" method="post">
            <input type="hidden" name="jeton_formulaire" value="<?= e(jetonFormulaire()) ?>">
            <div class="form-field">
                <label for="nom">Nom de la liste</label>
                <input
                    id="nom"
                    name="nom"
                    type="text"
                    maxlength="100"
                    value="<?= e($nom) ?>"
                    required
                >
            </div>
            <button type="submit">Créer la liste</button>
        </form>
<?php
require_once __DIR__ . '/includes/footer.php';
