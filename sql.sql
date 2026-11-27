CREATE DATABASE IF NOT EXISTS sqlbase
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sqlbase;

CREATE TABLE utilisateur (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identifiant VARCHAR(50) NOT NULL UNIQUE,
    mdp_hash VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE liste (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    utilisateur_id INT UNSIGNED NOT NULL,
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_liste_utilisateur
        FOREIGN KEY (utilisateur_id)
        REFERENCES utilisateur(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tache (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    liste_id INT UNSIGNED NOT NULL,
    titre VARCHAR(255) NOT NULL,
    description TEXT NULL,
    priorite ENUM('basse', 'normale', 'haute') NOT NULL DEFAULT 'normale',
    statut ENUM('a_faire', 'en_cours', 'terminee') NOT NULL DEFAULT 'a_faire',
    echeance DATE NULL,
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tache_liste
        FOREIGN KEY (liste_id)
        REFERENCES liste(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO utilisateur (identifiant, mdp_hash) VALUES
    ('admin', '$2y$12$lOQWGy9BudNHY1Mr3PRJP.l6jPLfLUk0gQ7zr9G5A1T5IiZhVYE9u'),
    ('admin1', '$2y$12$u1GS.JpsjLX1EYORgycLTOEr4nURrMA/ZoUpj17eXSuuAGcbCIT0C');

INSERT INTO liste (nom, utilisateur_id) VALUES ('Liste 1', 1);
INSERT INTO liste (nom, utilisateur_id) VALUES ('Liste 2', 1);
INSERT INTO liste (nom, utilisateur_id) VALUES ('Liste 3', 2);

INSERT INTO tache (liste_id, titre, description, priorite, statut, echeance) VALUES
    (1, 'Préparer le plan', 'Définir les grandes étapes.', 'basse', 'a_faire', '2026-12-01'),
    (1, 'Relire le cahier des charges', 'Vérifier les critères attendus.', 'normale', 'en_cours', '2026-11-30'),
    (1, 'Envoyer le dossier', NULL, 'haute', 'terminee', NULL),
    (1, 'Vérifier l’échappement : <b>test</b>', 'Le titre doit rester du texte.', 'haute', 'a_faire', NULL),
    (1, 'Faire le point', NULL, 'basse', 'terminee', '2026-12-05'),
    (2, 'Lister les idées', NULL, 'haute', 'en_cours', '2026-12-03'),
    (2, 'Choisir les couleurs', 'Comparer les variantes.', 'normale', 'a_faire', NULL),
    (2, 'Créer la maquette', NULL, 'basse', 'terminee', '2026-11-20'),
    (2, 'Préparer les tests', NULL, 'haute', 'a_faire', '2026-12-02'),
    (2, 'Relire la maquette', NULL, 'normale', 'en_cours', '2026-12-10'),
    (3, 'Planifier la semaine', NULL, 'basse', 'a_faire', '2026-12-01'),
    (3, 'Faire les courses', NULL, 'normale', 'terminee', NULL),
    (3, 'Appeler le client', 'Confirmer le rendez-vous.', 'haute', 'en_cours', '2026-12-15'),
    (3, 'Mettre à jour le planning', NULL, 'normale', 'a_faire', NULL),
    (3, 'Envoyer un compte-rendu', NULL, 'basse', 'terminee', '2026-11-22');