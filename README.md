# ToDo List

Application web de gestion de tâches réalisée en PHP avec une base de données MySQL. Les utilisateurs peuvent créer un compte, se connecter et accéder à leur espace personnel.

## Installation

1. Installer et démarrer WampServer (ou un environnement compatible avec PHP et MySQL).
2. Placer ou cloner le projet dans le dossier web, par exemple `C:\wamp64\www\Projet 1 php`.
3. Vérifier les paramètres `$host`, `$dbname`, `$username` et `$password` dans `includes/connexion-bdd.php`. Adaptez l'utilisateur et le mot de passe à votre installation MySQL.
4. Pour une première installation, ouvrir phpMyAdmin et importer `sql.sql`. Le script crée la base `sqlbase`, ses tables et les données de départ. Si la base précédente existe déjà, ne réimportez pas ce script.
5. Pour une base d’une étape précédente, lancez les migrations dans l’ordre depuis la racine du projet : `php migrations/etape-2.php`, puis `php migrations/etape-3.php`. Elles conservent les comptes, listes et tâches existants.
6. Ouvrir le projet dans le navigateur, par exemple : `http://localhost/Projet%201%20php/`.

## Comptes de test

- Identifiant `admin`, mot de passe `admin`
- Identifiant `admin1`, mot de passe `admin1`

Ces comptes sont réservés aux essais locaux. Les mots de passe sont enregistrés sous forme d’empreintes dans la base ; les mots de passe choisis lors d’une inscription doivent comporter au moins 8 caractères. Le script SQL fournit 15 tâches de test, réparties entre tous les statuts et toutes les priorités.

Si la connexion à la base échoue, le site affiche un message neutre. Le détail de l'erreur est envoyé au journal PHP configuré par votre environnement.
