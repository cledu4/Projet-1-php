<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

$erreur = '';
$identifiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierJetonFormulaire();
    $identifiantSaisi = $_POST['identifiant'] ?? '';
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $identifiant = is_string($identifiantSaisi) ? trim($identifiantSaisi) : '';

    if (!is_string($identifiantSaisi) || !is_string($motDePasse) || $identifiant === '' || $motDePasse === '') {
        $erreur = 'Identifiant ou mot de passe incorrect.';
    } else {
        try {
            $utilisateur = chercherUtilisateurParIdentifiant($pdo, $identifiant);

            if ($utilisateur !== null && password_verify($motDePasse, $utilisateur['mdp_hash'])) {
                session_regenerate_id(true);
                unset($_SESSION['jeton_formulaire']);
                $_SESSION['utilisateur'] = [
                    'id' => (int) $utilisateur['id'],
                    'identifiant' => $utilisateur['identifiant'],
                ];

                ajouterMessage('Connexion réussie.');
                header('Location: index.php');
                exit;
            }

            $erreur = 'Identifiant ou mot de passe incorrect.';
        } catch (PDOException $exception) {
            error_log('Connexion utilisateur impossible : ' . $exception->getMessage());
            $erreur = 'La connexion est temporairement impossible. Réessayez plus tard.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
        <h1>Connexion</h1>
        <?php if ($erreur !== ''): ?>
            <p class="form-errors" role="alert"><?= e($erreur) ?></p>
        <?php endif; ?>
        <form class="form-card" action="connexion.php" method="post">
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
                <label for="mot_de_passe">Mot de passe</label>
                <input
                    id="mot_de_passe"
                    name="mot_de_passe"
                    type="password"
                    autocomplete="current-password"
                    required
                >
            </div>
            <button type="submit">Se connecter</button>
        </form>
<?php
require_once __DIR__ . '/includes/footer.php';
