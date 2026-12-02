<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
exigerConnexion();

$utilisateur = utilisateurConnecte();
$listeId = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? lireId(INPUT_POST, 'liste_id')
    : lireId(INPUT_GET, 'id');

if ($listeId === null) {
    afficherIntrouvable();
}

$liste = chercherListeParIdEtUtilisateur($pdo, $listeId, $utilisateur['id']);

if ($liste === null) {
    afficherIntrouvable();
}

$erreurs = [];
$nom = $liste['nom'];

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
            renommerListe($pdo, $listeId, $utilisateur['id'], $nom);
            ajouterMessage('Liste renommée.');
            rediriger('liste.php?id=' . $listeId);
        } catch (PDOException $exception) {
            error_log('Renommage de liste impossible : ' . $exception->getMessage());
            $erreurs[] = 'Le renommage de la liste est temporairement impossible.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
        <h1>Renommer la liste</h1>
        <p><a href="liste.php?id=<?= (int) $liste['id'] ?>">Retour à la liste</a></p>
        <?php if ($erreurs !== []): ?>
            <ul class="form-errors" role="alert">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form class="form-card" action="renommer-liste.php?id=<?= (int) $liste['id'] ?>" method="post">
            <input type="hidden" name="jeton_formulaire" value="<?= e(jetonFormulaire()) ?>">
            <input type="hidden" name="liste_id" value="<?= (int) $liste['id'] ?>">
            <div class="form-field">
                <label for="nom">Nouveau nom</label>
                <input
                    id="nom"
                    name="nom"
                    type="text"
                    maxlength="100"
                    value="<?= e($nom) ?>"
                    required
                >
            </div>
            <button type="submit">Enregistrer</button>
        </form>
<?php
require_once __DIR__ . '/includes/footer.php';
