<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
exigerConnexion();

$utilisateur = utilisateurConnecte();
$listes = obtenirListesUtilisateur($pdo, $utilisateur['id']);

foreach ($listes as $index => $liste) {
    $nombreTaches = (int) $liste['nombre_taches'];
    $tachesTerminees = (int) $liste['taches_terminees'];
    $listes[$index]['nombre_taches'] = $nombreTaches;
    $listes[$index]['taches_terminees'] = $tachesTerminees;
    $listes[$index]['avancement'] = $nombreTaches > 0
        ? (int) round($tachesTerminees / $nombreTaches * 100)
        : 0;
}

require_once __DIR__ . '/includes/header.php';
?>
        <h1>Mes listes</h1>
        <?php if ($listes === []): ?>
            <p>Vous n’avez pas encore de liste.</p>
        <?php else: ?>
            <div class="list-grid">
                <?php foreach ($listes as $liste): ?>
                    <article class="content-card">
                        <h2>
                            <a href="liste.php?id=<?= (int) $liste['id'] ?>"><?= e($liste['nom']) ?></a>
                        </h2>
                        <p><?= $liste['nombre_taches'] ?> tâche(s)</p>
                        <p><?= $liste['taches_terminees'] ?> terminée(s) sur <?= $liste['nombre_taches'] ?> — <?= $liste['avancement'] ?> %</p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
<?php
require_once __DIR__ . '/includes/footer.php';
