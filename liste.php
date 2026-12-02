<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
exigerConnexion();

$utilisateur = utilisateurConnecte();
$listeId = lireId(INPUT_GET, 'id');

if ($listeId === null) {
    afficherIntrouvable();
}

$liste = chercherListeParIdEtUtilisateur($pdo, $listeId, $utilisateur['id']);

if ($liste === null) {
    afficherIntrouvable();
}

$statut = filter_input(INPUT_GET, 'statut');
$priorite = filter_input(INPUT_GET, 'priorite');
$tri = filter_input(INPUT_GET, 'tri');
$recherche = trim((string) filter_input(INPUT_GET, 'recherche'));

$statut = isset(LIBELLES_STATUTS[$statut]) ? $statut : '';
$priorite = isset(LIBELLES_PRIORITES[$priorite]) ? $priorite : '';
$tri = isset(LIBELLES_TRIS[$tri]) ? $tri : 'creation';

$tachesListe = obtenirTachesListe($pdo, $listeId, $utilisateur['id']);
$taches = filtrerEtTrierTaches($tachesListe, $statut, $priorite, $recherche, $tri);

require_once __DIR__ . '/includes/header.php';
?>
        <h1><?= e($liste['nom']) ?></h1>
        <div class="actions-bar">
            <a href="mes-listes.php">Retour à mes listes</a>
            <a class="button-link" href="ajouter-tache.php?liste_id=<?= (int) $liste['id'] ?>">Ajouter une tâche</a>
            <a class="button-link button-secondary" href="renommer-liste.php?id=<?= (int) $liste['id'] ?>">Renommer la liste</a>
            <form class="inline-form" action="supprimer-liste.php" method="post">
                <input type="hidden" name="jeton_formulaire" value="<?= e(jetonFormulaire()) ?>">
                <input type="hidden" name="liste_id" value="<?= (int) $liste['id'] ?>">
                <button class="button-danger" type="submit">Supprimer la liste</button>
            </form>
        </div>

        <form class="form-card filtres-taches" action="liste.php" method="get" aria-label="Filtres des tâches">
            <input type="hidden" name="id" value="<?= $listeId ?>">
            <div class="form-field">
                <label for="filtre-statut">Filtrer par statut</label>
                <select id="filtre-statut" name="statut">
                    <option value="">Tous les statuts</option>
                    <?php foreach (LIBELLES_STATUTS as $cle => $libelle): ?>
                        <option value="<?= e($cle) ?>"<?= $statut === $cle ? ' selected' : '' ?>><?= e($libelle) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="filtre-priorite">Filtrer par priorité</label>
                <select id="filtre-priorite" name="priorite">
                    <option value="">Toutes les priorités</option>
                    <?php foreach (LIBELLES_PRIORITES as $cle => $libelle): ?>
                        <option value="<?= e($cle) ?>"<?= $priorite === $cle ? ' selected' : '' ?>><?= e($libelle) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="recherche">Rechercher dans le titre</label>
                <input type="search" id="recherche" name="recherche" value="<?= e($recherche) ?>">
            </div>
            <div class="form-field">
                <label for="tri">Trier par</label>
                <select id="tri" name="tri">
                    <?php foreach (LIBELLES_TRIS as $cle => $libelle): ?>
                        <option value="<?= e($cle) ?>"<?= $tri === $cle ? ' selected' : '' ?>><?= e($libelle) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="actions-bar">
                <button type="submit">Appliquer</button>
                <a href="liste.php?id=<?= $listeId ?>">Réinitialiser</a>
            </div>
        </form>

        <?php if ($tachesListe === []): ?>
            <p>Cette liste ne contient aucune tâche.</p>
        <?php elseif ($taches === []): ?>
            <p>Aucune tâche ne correspond à ces critères.</p>
        <?php else: ?>
            <div class="task-list">
                <?php foreach ($taches as $tache): ?>
                    <article class="content-card">
                        <h2><?= e($tache['titre']) ?></h2>
                        <p>
                            <strong>Statut :</strong>
                            <?= e(LIBELLES_STATUTS[$tache['statut']] ?? 'Inconnu') ?>
                        </p>
                        <p>
                            <strong>Priorité :</strong>
                            <?= e(LIBELLES_PRIORITES[$tache['priorite']] ?? 'Inconnue') ?>
                        </p>
                        <?php if ($tache['description'] !== null && $tache['description'] !== ''): ?>
                            <p><?= nl2br(e($tache['description'])) ?></p>
                        <?php endif; ?>
                        <?php if ($tache['echeance'] !== null): ?>
                            <p><strong>Échéance :</strong> <?= e($tache['echeance']) ?></p>
                        <?php endif; ?>
                        <div class="task-actions">
                            <form class="inline-form" action="changer-statut.php" method="post">
                                <input type="hidden" name="jeton_formulaire" value="<?= e(jetonFormulaire()) ?>">
                                <input type="hidden" name="tache_id" value="<?= (int) $tache['id'] ?>">
                                <label for="statut-<?= (int) $tache['id'] ?>">Statut</label>
                                <select id="statut-<?= (int) $tache['id'] ?>" name="statut">
                                    <?php foreach (LIBELLES_STATUTS as $cle => $libelle): ?>
                                        <option value="<?= e($cle) ?>"<?= $tache['statut'] === $cle ? ' selected' : '' ?>>
                                            <?= e($libelle) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">Mettre à jour</button>
                            </form>
                            <form class="inline-form" action="supprimer-tache.php" method="post">
                                <input type="hidden" name="jeton_formulaire" value="<?= e(jetonFormulaire()) ?>">
                                <input type="hidden" name="tache_id" value="<?= (int) $tache['id'] ?>">
                                <button class="button-danger" type="submit">Supprimer</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
<?php
require_once __DIR__ . '/includes/footer.php';
