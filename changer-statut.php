<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
exigerConnexion();
exigerMethodePost('mes-listes.php');

$utilisateur = utilisateurConnecte();
$tacheId = lireId(INPUT_POST, 'tache_id');
$statut = $_POST['statut'] ?? '';

if ($tacheId === null) {
    ajouterMessage('Opération refusée : tâche invalide.', 'erreur');
    rediriger('mes-listes.php');
}

$tache = chercherTacheParIdEtUtilisateur($pdo, $tacheId, $utilisateur['id']);

if ($tache === null) {
    ajouterMessage('Opération refusée : tâche introuvable.', 'erreur');
    rediriger('mes-listes.php');
}

$listeId = (int) $tache['liste_id'];

if (!is_string($statut) || !isset(LIBELLES_STATUTS[$statut])) {
    ajouterMessage('Le statut choisi n’est pas valide.', 'erreur');
    rediriger('liste.php?id=' . $listeId);
}

try {
    changerStatutTache($pdo, $tacheId, $utilisateur['id'], $statut);
    ajouterMessage('Statut de la tâche mis à jour.');
} catch (PDOException $exception) {
    error_log('Modification du statut impossible : ' . $exception->getMessage());
    ajouterMessage('La mise à jour du statut est temporairement impossible.', 'erreur');
}

rediriger('liste.php?id=' . $listeId);
