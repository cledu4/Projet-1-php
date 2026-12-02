<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    require_once __DIR__ . '/includes/header.php';
    ?>
        <h1>Méthode non autorisée</h1>
        <p>Utilisez le formulaire de déconnexion.</p>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

verifierJetonFormulaire();
unset($_SESSION['utilisateur'], $_SESSION['jeton_formulaire']);
session_regenerate_id(true);
ajouterMessage('Vous êtes déconnecté.');

header('Location: index.php');
exit;
