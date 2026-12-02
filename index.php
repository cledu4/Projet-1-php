<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

$utilisateur = utilisateurConnecte();
if ($utilisateur !== null) {
    $nombreListes = compterListesUtilisateur($pdo, $utilisateur['id']);
    $tachesParStatut = compterTachesParStatut($pdo, $utilisateur['id']);
    $prochainesTaches = obtenirProchainesTaches($pdo, $utilisateur['id']);
    foreach ($prochainesTaches as $index => $tache) {
        $date = new DateTimeImmutable($tache['echeance']);
        $prochainesTaches[$index]['date_affichee'] = $date->format('d/m/Y');
    }
}

require_once __DIR__ . '/includes/header.php';
?>
    <?php if ($utilisateur === null): ?>
        <h1>Bienvenue sur votre ToDo List</h1>
        <p>Créez un compte ou connectez-vous pour retrouver votre espace personnel.</p>
    <?php else: ?>
        <h1>Tableau de bord</h1>
        <p><a href="mes-listes.php">Mes listes (<?= $nombreListes ?>)</a></p>

        <h2>Tâches par statut</h2>
        <dl class="list-grid totaux-statuts">
            <?php foreach (LIBELLES_STATUTS as $statut => $libelle): ?>
                <div class="content-card">
                    <dt><?= e($libelle) ?></dt>
                    <dd><?= (int) ($tachesParStatut[$statut] ?? 0) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>

        <h2>Prochaines échéances</h2>
        <?php if ($prochainesTaches === []): ?>
            <p>Aucune tâche en attente avec une échéance.</p>
        <?php else: ?>
            <ol class="prochaines-echeances">
                <?php foreach ($prochainesTaches as $tache): ?>
                    <li>
                        <time datetime="<?= e($tache['echeance']) ?>"><?= e($tache['date_affichee']) ?></time>
                        <span><strong><?= e($tache['titre']) ?></strong><br>
                            <a href="liste.php?id=<?= (int) $tache['liste_id'] ?>"><?= e($tache['nom_liste']) ?></a>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    <?php endif; ?>
<?php
require_once __DIR__ . '/includes/footer.php';
