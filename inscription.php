<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

$erreurs = [];
$identifiant = '';
$identifiantSaisi = $_POST['identifiant'] ?? '';
$motDePasseSaisi = $_POST['mot_de_passe'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJetonFormulaire();
    if (is_string($identifiantSaisi)) {
        $identifiant = trim($identifiantSaisi);
    }

    if (!is_string($identifiantSaisi) || !is_string($motDePasseSaisi)) {
        $erreurs[] = 'Veuillez saisir un identifiant et un mot de passe valides.';
    } else {
        if ($identifiant === '') {
            $erreurs[] = 'L’identifiant est obligatoire.';
        } elseif (longueurTexte($identifiant) > 50) {
            $erreurs[] = 'L’identifiant ne doit pas dépasser 50 caractères.';
        }

        if ($motDePasseSaisi === '') {
            $erreurs[] = 'Le mot de passe est obligatoire.';
        } elseif (longueurTexte($motDePasseSaisi) < 8) {
            $erreurs[] = 'Le mot de passe doit comporter au moins 8 caractères.';
        }
    }

    if ($erreurs === []) {
        try {
            if (chercherUtilisateurParIdentifiant($pdo, $identifiant) !== null) {
                $erreurs[] = 'Cet identifiant est déjà utilisé.';
            } else {
                $mdpHash = password_hash($motDePasseSaisi, PASSWORD_DEFAULT);
                ajouterUtilisateur($pdo, $identifiant, $mdpHash);

                ajouterMessage('Votre compte a été créé. Vous pouvez maintenant vous connecter.');
                header('Location: connexion.php');
                exit;
            }
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $erreurs[] = 'Cet identifiant est déjà utilisé.';
            } else {
                error_log('Inscription impossible : ' . $exception->getMessage());
                $erreurs[] = 'La création du compte est temporairement impossible. Réessayez plus tard.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
        <h1>Inscription</h1>
        <?php if ($erreurs !== []): ?>
            <ul class="form-errors" role="alert">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form class="form-card" action="inscription.php" method="post">
            <input type="hidden" name="jeton_formulaire" value="<?= e(jetonFormulaire()) ?>">
            <div class="form-field">
                <label for="identifiant">Identifiant</label>
                <input
                    id="identifiant"
                    name="identifiant"
                    type="text"
                    maxlength="50"
                    autocomplete="username"
                    value="<?= e($identifiant) ?>"
                    required
                >
            </div>
            <div class="form-field">
                <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
                <input
                    id="mot_de_passe"
                    name="mot_de_passe"
                    type="password"
                    autocomplete="new-password"
                    required
                >
            </div>
            <button type="submit">Créer mon compte</button>
        </form>
<?php
require_once __DIR__ . '/includes/footer.php';
