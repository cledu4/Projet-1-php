<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
exigerConnexion();

$utilisateur = utilisateurConnecte();
$listeId = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? lireId(INPUT_POST, 'liste_id')
    : lireId(INPUT_GET, 'liste_id');

if ($listeId === null) {
    afficherIntrouvable();
}

$liste = chercherListeParIdEtUtilisateur($pdo, $listeId, $utilisateur['id']);

if ($liste === null) {
    afficherIntrouvable();
}

$erreurs = [];
$titre = '';
$description = '';
$priorite = 'normale';
$echeance = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJetonFormulaire();
    $titreSaisi = $_POST['titre'] ?? '';
    $descriptionSaisie = $_POST['description'] ?? '';
    $prioriteSaisie = $_POST['priorite'] ?? '';
    $echeanceSaisie = $_POST['echeance'] ?? '';

    if (
        !is_string($titreSaisi)
        || !is_string($descriptionSaisie)
        || !is_string($prioriteSaisie)
        || !is_string($echeanceSaisie)
    ) {
        $erreurs[] = 'Les données envoyées sont invalides.';
    } else {
        $titre = trim($titreSaisi);
        $description = trim($descriptionSaisie);
        $priorite = $prioriteSaisie;
        $echeance = trim($echeanceSaisie);

        if ($titre === '') {
            $erreurs[] = 'Le titre de la tâche est obligatoire.';
        } elseif (longueurTexte($titre) > 255) {
            $erreurs[] = 'Le titre de la tâche ne doit pas dépasser 255 caractères.';
        }

        if (!isset(LIBELLES_PRIORITES[$priorite])) {
            $erreurs[] = 'La priorité choisie n’est pas valide.';
        }

        if ($echeance !== '' && !estDateValide($echeance)) {
            $erreurs[] = 'La date d’échéance n’est pas valide.';
        }
    }

    if ($erreurs === []) {
        try {
            ajouterTache(
                $pdo,
                $listeId,
                $titre,
                $description !== '' ? $description : null,
                $priorite,
                $echeance !== '' ? $echeance : null
            );
            ajouterMessage('Tâche ajoutée.');
            rediriger('liste.php?id=' . $listeId);
        } catch (PDOException $exception) {
            error_log('Ajout de tâche impossible : ' . $exception->getMessage());
            $erreurs[] = 'L’ajout de la tâche est temporairement impossible.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
        <h1>Ajouter une tâche — <?= e($liste['nom']) ?></h1>
        <p><a href="liste.php?id=<?= (int) $liste['id'] ?>">Retour à la liste</a></p>
        <?php if ($erreurs !== []): ?>
            <ul class="form-errors" role="alert">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form class="form-card" action="ajouter-tache.php?liste_id=<?= (int) $liste['id'] ?>" method="post">
            <input type="hidden" name="jeton_formulaire" value="<?= e(jetonFormulaire()) ?>">
            <input type="hidden" name="liste_id" value="<?= (int) $liste['id'] ?>">
            <div class="form-field">
                <label for="titre">Titre</label>
                <input
                    id="titre"
                    name="titre"
                    type="text"
                    maxlength="255"
                    value="<?= e($titre) ?>"
                    required
                >
            </div>
            <div class="form-field">
                <label for="description">Description (facultative)</label>
                <textarea id="description" name="description" rows="4"><?= e($description) ?></textarea>
            </div>
            <div class="form-field">
                <label for="priorite">Priorité</label>
                <select id="priorite" name="priorite">
                    <?php foreach (LIBELLES_PRIORITES as $cle => $libelle): ?>
                        <option value="<?= e($cle) ?>"<?= $priorite === $cle ? ' selected' : '' ?>>
                            <?= e($libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="echeance">Échéance (facultative)</label>
                <input
                    id="echeance"
                    name="echeance"
                    type="date"
                    value="<?= e($echeance) ?>"
                >
            </div>
            <button type="submit">Ajouter la tâche</button>
        </form>
<?php
require_once __DIR__ . '/includes/footer.php';
