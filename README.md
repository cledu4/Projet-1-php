# ToDo List

Application web de gestion de tâches réalisée en PHP avec une base de données MySQL. Cette première version met en place la structure du projet, la connexion PDO et le gabarit commun.

## Installation

1. Installer et démarrer WampServer (ou un environnement compatible avec PHP et MySQL).
2. Placer ou cloner le projet dans le dossier web, par exemple `C:\wamp64\www\Projet 1 php`.
3. Ouvrir phpMyAdmin et importer le fichier `sql.sql`. Le script crée la base `sqlbase`, ses tables et les données de départ.
4. Vérifier les paramètres `$host`, `$dbname`, `$username` et `$password` dans `includes/connexion-bdd.php`. Adaptez l'utilisateur et le mot de passe à votre installation MySQL.
5. Ouvrir le projet dans le navigateur, par exemple : `http://localhost/Projet%201%20php/`.

Si la connexion à la base échoue, le site affiche un message neutre. Le détail de l'erreur est envoyé au journal PHP configuré par votre environnement.
