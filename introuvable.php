<?php

require_once __DIR__ . '/includes/init.php';
http_response_code(404);
$utilisateur = utilisateurConnecte();

require_once __DIR__ . '/includes/header.php';
?>
        <h1>Page introuvable</h1>
        <p>Cette liste n’existe pas ou ne vous appartient pas.</p>
        <?php if ($utilisateur !== null): ?>
            <p><a href="mes-listes.php">Retour à mes listes</a></p>
        <?php else: ?>
            <p><a href="index.php">Retour à l’accueil</a></p>
        <?php endif; ?>
<?php
require_once __DIR__ . '/includes/footer.php';
