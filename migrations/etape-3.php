<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../includes/connexion-bdd.php';

function supprimerClesEtrangeres(PDO $pdo, string $table): void
{
    $requete = $pdo->prepare(
        'SELECT CONSTRAINT_NAME
        FROM information_schema.TABLE_CONSTRAINTS
        WHERE CONSTRAINT_SCHEMA = DATABASE()
            AND TABLE_NAME = :table
            AND CONSTRAINT_TYPE = :type'
    );
    $requete->execute([
        'table' => $table,
        'type' => 'FOREIGN KEY',
    ]);

    foreach ($requete->fetchAll(PDO::FETCH_COLUMN) as $nomContrainte) {
        $nomContrainte = str_replace('`', '``', $nomContrainte);
        $pdo->exec("ALTER TABLE `$table` DROP FOREIGN KEY `$nomContrainte`");
    }
}

function colonnesTable(PDO $pdo, string $table): array
{
    return $pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll(PDO::FETCH_COLUMN);
}

supprimerClesEtrangeres($pdo, 'liste');
supprimerClesEtrangeres($pdo, 'tache');

foreach (['utilisateur', 'liste', 'tache'] as $table) {
    $pdo->exec("ALTER TABLE `$table` ENGINE=InnoDB");
}

$colonnesListe = colonnesTable($pdo, 'liste');

if (in_array('titre', $colonnesListe, true) && !in_array('nom', $colonnesListe, true)) {
    $pdo->exec('ALTER TABLE liste CHANGE COLUMN titre nom VARCHAR(100) NOT NULL');
}

if (in_array('id_utilisateur', $colonnesListe, true) && !in_array('utilisateur_id', $colonnesListe, true)) {
    $pdo->exec('ALTER TABLE liste CHANGE COLUMN id_utilisateur utilisateur_id INT UNSIGNED NOT NULL');
}

$colonnesListe = colonnesTable($pdo, 'liste');
if (!in_array('nom', $colonnesListe, true) || !in_array('utilisateur_id', $colonnesListe, true)) {
    throw new RuntimeException('Les colonnes attendues pour la table liste sont absentes.');
}
if (!in_array('date_creation', $colonnesListe, true)) {
    $pdo->exec('ALTER TABLE liste ADD COLUMN date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP');
}

$colonnesTache = colonnesTable($pdo, 'tache');

if (in_array('id_liste', $colonnesTache, true) && !in_array('liste_id', $colonnesTache, true)) {
    $pdo->exec('ALTER TABLE tache CHANGE COLUMN id_liste liste_id INT UNSIGNED NOT NULL');
}

$colonnesTache = colonnesTable($pdo, 'tache');
if (!in_array('liste_id', $colonnesTache, true)) {
    throw new RuntimeException('La colonne liste_id est absente de la table tache.');
}
if (!in_array('description', $colonnesTache, true)) {
    $pdo->exec('ALTER TABLE tache ADD COLUMN description TEXT NULL');
}
if (!in_array('priorite', $colonnesTache, true)) {
    $pdo->exec("ALTER TABLE tache ADD COLUMN priorite ENUM('basse', 'normale', 'haute') NULL");
}
if (!in_array('statut', $colonnesTache, true)) {
    $pdo->exec("ALTER TABLE tache ADD COLUMN statut ENUM('a_faire', 'en_cours', 'terminee') NULL");
}
if (!in_array('echeance', $colonnesTache, true)) {
    $pdo->exec('ALTER TABLE tache ADD COLUMN echeance DATE NULL');
}
if (!in_array('date_creation', $colonnesTache, true)) {
    $pdo->exec('ALTER TABLE tache ADD COLUMN date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP');
}

if (in_array('termine', $colonnesTache, true)) {
    $pdo->exec(
        "UPDATE tache
        SET statut = CASE
            WHEN termine = 1 THEN 'terminee'
            ELSE 'a_faire'
        END,
        priorite = 'normale'"
    );
    $pdo->exec("ALTER TABLE tache MODIFY COLUMN statut ENUM('a_faire', 'en_cours', 'terminee') NOT NULL DEFAULT 'a_faire'");
    $pdo->exec("ALTER TABLE tache MODIFY COLUMN priorite ENUM('basse', 'normale', 'haute') NOT NULL DEFAULT 'normale'");
    $pdo->exec('ALTER TABLE tache DROP COLUMN termine');
} else {
    $pdo->exec("ALTER TABLE tache MODIFY COLUMN statut ENUM('a_faire', 'en_cours', 'terminee') NOT NULL DEFAULT 'a_faire'");
    $pdo->exec("ALTER TABLE tache MODIFY COLUMN priorite ENUM('basse', 'normale', 'haute') NOT NULL DEFAULT 'normale'");
}

$pdo->exec(
    'ALTER TABLE liste
    ADD CONSTRAINT fk_liste_utilisateur
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id)
    ON DELETE CASCADE'
);
$pdo->exec(
    'ALTER TABLE tache
    ADD CONSTRAINT fk_tache_liste
    FOREIGN KEY (liste_id) REFERENCES liste(id)
    ON DELETE CASCADE'
);

echo 'Migration du schéma des listes et des tâches terminée.' . PHP_EOL;
