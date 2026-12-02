# ToDo List

Application PHP et MySQL de gestion de tâches. Chaque compte possède ses listes et dispose d’un tableau de bord avec le nombre de tâches par statut et ses cinq premières échéances.

## Installation

1. Installer Git et WampServer avec PHP 8.2 ou plus, l’extension `pdo_mysql` et MySQL. Démarrer Apache et MySQL.
2. Ouvrir PowerShell et cloner le projet dans le dossier web de WampServer.

   ```powershell
   cd C:\wamp64\www
   git clone https://github.com/cledu4/Projet-1-php.git "Projet 1 php"
   ```

3. Dans phpMyAdmin, sélectionner le serveur MySQL. Sur une installation neuve, utiliser l’onglet **Importer** pour ouvrir le fichier `sql.sql` du projet. Le compte MySQL utilisé pour l’import doit pouvoir créer la base `sqlbase` et ses trois tables.
4. Dans `includes/connexion-bdd.php`, régler l’hôte, le nom de la base, l’utilisateur et le mot de passe de la connexion PHP selon votre installation locale.
5. Ouvrir [l’accueil local](http://localhost/Projet%201%20php/), choisir **Connexion** et utiliser un compte de test ci-dessous. Sur la base neuve, le compte `admin` voit deux listes. La rubrique **Prochaines échéances** affiche cinq tâches.

### Mise à jour d’une ancienne base

Si le projet utilise déjà des données d’une étape précédente, faire une sauvegarde et conserver la base existante. Depuis le dossier du projet, exécuter `php migrations/etape-2.php`, puis `php migrations/etape-3.php` avec le PHP de WampServer. L’import de `sql.sql` est réservé à une installation neuve.

## Comptes de test

- Identifiant `admin`, mot de passe `admin`
- Identifiant `admin1`, mot de passe `admin1`

Ces comptes sont réservés aux essais locaux. Les mots de passe sont enregistrés sous forme d’empreintes dans la base ; les mots de passe choisis lors d’une inscription doivent comporter au moins 8 caractères. Le script SQL fournit 15 tâches de test, réparties entre tous les statuts et toutes les priorités.

Si la connexion à la base échoue, le site affiche un message neutre. Le détail de l'erreur est envoyé au journal PHP configuré par votre environnement.
