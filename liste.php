<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
exigerConnexion();

$utilisateur = utilisateurConnecte();
$listeId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($listeId === false || $listeId === null) {
    http_response_code(404);
    require __DIR__ . '/introuvable.php';
    exit;
}

$liste = chercherListeParIdEtUtilisateur($pdo, $listeId, $utilisateur['id']);

if ($liste === null) {
    http_response_code(404);
    require __DIR__ . '/introuvable.php';
    exit;
}

$taches = obtenirTachesListe($pdo, $listeId, $utilisateur['id']);

require_once __DIR__ . '/includes/header.php';
?>
        <h1><?= e($liste['nom']) ?></h1>
        <p><a href="mes-listes.php">Retour à mes listes</a></p>

        <?php if ($taches === []): ?>
            <p>Cette liste ne contient aucune tâche.</p>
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
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
<?php
require_once __DIR__ . '/includes/footer.php';
