<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../includes/connexion-bdd.php';

$colonnes = $pdo->query('SHOW COLUMNS FROM utilisateur')->fetchAll(PDO::FETCH_COLUMN);
$aAncienMotDePasse = in_array('mot_de_passe', $colonnes, true);
$aHashMotDePasse = in_array('mdp_hash', $colonnes, true);

if ($aAncienMotDePasse) {
    if (!$aHashMotDePasse) {
        $pdo->exec('ALTER TABLE utilisateur ADD COLUMN mdp_hash VARCHAR(255) NULL AFTER identifiant');
    }

    $utilisateurs = $pdo->query('SELECT id, mot_de_passe FROM utilisateur')->fetchAll();
    $requete = $pdo->prepare('UPDATE utilisateur SET mdp_hash = :mdp_hash WHERE id = :id');

    foreach ($utilisateurs as $utilisateur) {
        $requete->execute([
            'mdp_hash' => password_hash($utilisateur['mot_de_passe'], PASSWORD_DEFAULT),
            'id' => (int) $utilisateur['id'],
        ]);
    }

    $pdo->exec('ALTER TABLE utilisateur MODIFY mdp_hash VARCHAR(255) NOT NULL');
    $pdo->exec('ALTER TABLE utilisateur DROP COLUMN mot_de_passe');
} elseif (!$aHashMotDePasse) {
    throw new RuntimeException('La table utilisateur ne contient aucune colonne de mot de passe reconnue.');
}

if (!in_array('date_inscription', $colonnes, true)) {
    $pdo->exec('ALTER TABLE utilisateur ADD COLUMN date_inscription TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP');
}

echo 'Migration de la table utilisateur terminée.' . PHP_EOL;
