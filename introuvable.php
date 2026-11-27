<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
http_response_code(404);
$utilisateur = utilisateurConnecte();

require_once __DIR__ . '/includes/header.php';
?>
        <h1>Page introuvable</h1>
        <p>La page demandée est introuvable.</p>
        <?php if ($utilisateur !== null): ?>
            <p><a href="mes-listes.php">Retour à mes listes</a></p>
        <?php else: ?>
            <p><a href="index.php">Retour à l’accueil</a></p>
        <?php endif; ?>
<?php
require_once __DIR__ . '/includes/footer.php';
