CREATE DATABASE IF NOT EXISTS sqlbase
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sqlbase;

CREATE TABLE utilisateur (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identifiant VARCHAR(50) NOT NULL UNIQUE,
    mdp_hash VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE liste (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    id_utilisateur INT UNSIGNED NOT NULL,
    CONSTRAINT fk_liste_utilisateur
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id)
        ON DELETE CASCADE
);

CREATE TABLE tache (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    termine BOOLEAN NOT NULL DEFAULT FALSE,
    id_liste INT UNSIGNED NOT NULL,
    CONSTRAINT fk_tache_liste
        FOREIGN KEY (id_liste)
        REFERENCES liste(id)
        ON DELETE CASCADE
);

INSERT INTO utilisateur (identifiant, mdp_hash) VALUES
    ('admin', '$2y$12$lOQWGy9BudNHY1Mr3PRJP.l6jPLfLUk0gQ7zr9G5A1T5IiZhVYE9u'),
    ('admin1', '$2y$12$u1GS.JpsjLX1EYORgycLTOEr4nURrMA/ZoUpj17eXSuuAGcbCIT0C');

INSERT INTO liste (titre, id_utilisateur) VALUES ('Liste 1', 1);
INSERT INTO liste (titre, id_utilisateur) VALUES ('Liste 2', 1);
INSERT INTO liste (titre, id_utilisateur) VALUES ('Liste 3', 2);

INSERT INTO tache (titre, termine, id_liste) VALUES ('Tâche 1', false, 1);
INSERT INTO tache (titre, termine, id_liste) VALUES ('Tâche 2', true, 1);
INSERT INTO tache (titre, termine, id_liste) VALUES ('Tâche 3', false, 2);
INSERT INTO tache (titre, termine, id_liste) VALUES ('Tâche 4', true, 3);
INSERT INTO tache (titre, termine, id_liste) VALUES ('Tâche 5', false, 3);
INSERT INTO tache (titre, termine, id_liste) VALUES ('Tâche 6', true, 2);
INSERT INTO tache (titre, termine, id_liste) VALUES ('Tâche 7', false, 1);
INSERT INTO tache (titre, termine, id_liste) VALUES ('Tâche 8', true, 2);
INSERT INTO tache (titre, termine, id_liste) VALUES ('Tâche 9', false, 3);
INSERT INTO tache (titre, termine, id_liste) VALUES ('Tâche 10', true, 1);