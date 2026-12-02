<?php
declare(strict_types=1);
$utilisateur = utilisateurConnecte();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ToDo List</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-content">
            <a class="site-title" href="index.php">ToDo List</a>
            <nav class="site-navigation" aria-label="Navigation principale">
                <a href="index.php">Accueil</a>
                <?php if ($utilisateur !== null): ?>
                    <a href="mes-listes.php">Mes listes</a>
                    <span>Connecté : <?= e($utilisateur['identifiant']) ?></span>
                    <form action="deconnexion.php" method="post">
                        <input type="hidden" name="jeton_formulaire" value="<?= e(jetonFormulaire()) ?>">
                        <button type="submit">Déconnexion</button>
                    </form>
                <?php else: ?>
                    <a href="connexion.php">Connexion</a>
                    <a href="inscription.php">Inscription</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">
        <?php afficherMessage(); ?>
