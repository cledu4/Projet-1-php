<?php

declare(strict_types=1);

const LIBELLES_STATUTS = [
    'a_faire' => 'À faire',
    'en_cours' => 'En cours',
    'terminee' => 'Terminée',
];

const LIBELLES_PRIORITES = [
    'basse' => 'Basse',
    'normale' => 'Normale',
    'haute' => 'Haute',
];

const LIBELLES_TRIS = [
    'creation' => 'Création (plus récentes d’abord)',
    'echeance' => 'Échéance (plus proches d’abord)',
    'titre' => 'Titre (A à Z)',
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function chercherUtilisateurParIdentifiant(PDO $pdo, string $identifiant): ?array
{
    $requete = $pdo->prepare(
        'SELECT id, identifiant, mdp_hash
        FROM utilisateur
        WHERE identifiant = :identifiant'
    );
    $requete->execute(['identifiant' => $identifiant]);
    $utilisateur = $requete->fetch();

    return $utilisateur === false ? null : $utilisateur;
}

function ajouterUtilisateur(PDO $pdo, string $identifiant, string $mdpHash): void
{
    $requete = $pdo->prepare(
        'INSERT INTO utilisateur (identifiant, mdp_hash)
        VALUES (:identifiant, :mdp_hash)'
    );
    $requete->execute([
        'identifiant' => $identifiant,
        'mdp_hash' => $mdpHash,
    ]);
}

function compterListesUtilisateur(PDO $pdo, int $utilisateurId): int
{
    $requete = $pdo->prepare('SELECT COUNT(*) FROM liste WHERE utilisateur_id = :utilisateur_id');
    $requete->execute(['utilisateur_id' => $utilisateurId]);

    return (int) $requete->fetchColumn();
}

function compterTachesParStatut(PDO $pdo, int $utilisateurId): array
{
    $requete = $pdo->prepare(
        'SELECT t.statut, COUNT(*) AS nombre
        FROM tache AS t
        INNER JOIN liste AS l ON l.id = t.liste_id
        WHERE l.utilisateur_id = :utilisateur_id
        GROUP BY t.statut'
    );
    $requete->execute(['utilisateur_id' => $utilisateurId]);

    return $requete->fetchAll(PDO::FETCH_KEY_PAIR);
}

function obtenirProchainesTaches(PDO $pdo, int $utilisateurId): array
{
    $requete = $pdo->prepare(
        'SELECT t.titre, t.echeance, l.id AS liste_id, l.nom AS nom_liste
        FROM tache AS t
        INNER JOIN liste AS l ON l.id = t.liste_id
        WHERE l.utilisateur_id = :utilisateur_id
            AND t.statut <> :statut_termine AND t.echeance IS NOT NULL
        ORDER BY t.echeance ASC, t.id ASC
        LIMIT 5'
    );
    $requete->execute(['utilisateur_id' => $utilisateurId, 'statut_termine' => 'terminee']);

    return $requete->fetchAll();
}

function obtenirListesUtilisateur(PDO $pdo, int $utilisateurId): array
{
    $requete = $pdo->prepare(
        'SELECT
            l.id,
            l.nom,
            l.date_creation,
            COUNT(t.id) AS nombre_taches,
            COUNT(CASE WHEN t.statut = :statut_termine THEN t.id END) AS taches_terminees
        FROM liste AS l
        LEFT JOIN tache AS t ON t.liste_id = l.id
        WHERE l.utilisateur_id = :utilisateur_id
        GROUP BY l.id, l.nom, l.date_creation
        ORDER BY l.date_creation DESC, l.id DESC'
    );
    $requete->execute([
        'statut_termine' => 'terminee',
        'utilisateur_id' => $utilisateurId,
    ]);

    return $requete->fetchAll();
}

function chercherListeParIdEtUtilisateur(PDO $pdo, int $listeId, int $utilisateurId): ?array
{
    $requete = $pdo->prepare(
        'SELECT id, nom, utilisateur_id, date_creation
        FROM liste
        WHERE id = :liste_id AND utilisateur_id = :utilisateur_id'
    );
    $requete->execute([
        'liste_id' => $listeId,
        'utilisateur_id' => $utilisateurId,
    ]);
    $liste = $requete->fetch();

    return $liste === false ? null : $liste;
}

function ajouterListe(PDO $pdo, string $nom, int $utilisateurId): int
{
    $requete = $pdo->prepare(
        'INSERT INTO liste (nom, utilisateur_id)
        VALUES (:nom, :utilisateur_id)'
    );
    $requete->execute([
        'nom' => $nom,
        'utilisateur_id' => $utilisateurId,
    ]);

    return (int) $pdo->lastInsertId();
}

function renommerListe(PDO $pdo, int $listeId, int $utilisateurId, string $nom): void
{
    $requete = $pdo->prepare(
        'UPDATE liste
        SET nom = :nom
        WHERE id = :liste_id AND utilisateur_id = :utilisateur_id'
    );
    $requete->execute([
        'nom' => $nom,
        'liste_id' => $listeId,
        'utilisateur_id' => $utilisateurId,
    ]);
}

function supprimerListe(PDO $pdo, int $listeId, int $utilisateurId): bool
{
    $requete = $pdo->prepare(
        'DELETE FROM liste
        WHERE id = :liste_id AND utilisateur_id = :utilisateur_id'
    );
    $requete->execute([
        'liste_id' => $listeId,
        'utilisateur_id' => $utilisateurId,
    ]);

    return $requete->rowCount() > 0;
}

function obtenirTachesListe(PDO $pdo, int $listeId, int $utilisateurId): array
{
    $requete = $pdo->prepare(
        'SELECT t.id, t.titre, t.description, t.priorite, t.statut, t.echeance, t.date_creation
        FROM tache AS t
        INNER JOIN liste AS l ON l.id = t.liste_id
        WHERE t.liste_id = :liste_id AND l.utilisateur_id = :utilisateur_id
        ORDER BY t.date_creation DESC, t.id DESC'
    );
    $requete->execute([
        'liste_id' => $listeId,
        'utilisateur_id' => $utilisateurId,
    ]);

    return $requete->fetchAll();
}

function filtrerEtTrierTaches(array $taches, string $statut, string $priorite, string $recherche, string $tri): array
{
    $minuscules = function_exists('mb_strtolower') ? 'mb_strtolower' : 'strtolower';
    $mot = $minuscules($recherche);
    $resultat = array_filter($taches, static function (array $tache) use ($statut, $priorite, $mot, $minuscules): bool {
        return ($statut === '' || $tache['statut'] === $statut)
            && ($priorite === '' || $tache['priorite'] === $priorite)
            && ($mot === '' || str_contains($minuscules($tache['titre']), $mot));
    });

    $alphabet = $tri === 'titre' && class_exists(Collator::class) ? new Collator('fr_FR') : null;
    usort($resultat, static function (array $a, array $b) use ($tri, $alphabet): int {
        return match ($tri) {
            'titre' => $alphabet?->compare($a['titre'], $b['titre']) ?? strnatcasecmp($a['titre'], $b['titre']),
            'echeance' => (($a['echeance'] === null) <=> ($b['echeance'] === null))
                ?: ($a['echeance'] <=> $b['echeance']),
            default => $b['date_creation'] <=> $a['date_creation'],
        };
    });

    return $resultat;
}

function chercherTacheParIdEtUtilisateur(PDO $pdo, int $tacheId, int $utilisateurId): ?array
{
    $requete = $pdo->prepare(
        'SELECT t.id, t.liste_id, t.titre, t.description, t.priorite, t.statut, t.echeance
        FROM tache AS t
        INNER JOIN liste AS l ON l.id = t.liste_id
        WHERE t.id = :tache_id AND l.utilisateur_id = :utilisateur_id'
    );
    $requete->execute([
        'tache_id' => $tacheId,
        'utilisateur_id' => $utilisateurId,
    ]);
    $tache = $requete->fetch();

    return $tache === false ? null : $tache;
}

function ajouterTache(
    PDO $pdo,
    int $listeId,
    string $titre,
    ?string $description,
    string $priorite,
    ?string $echeance
): void {
    $requete = $pdo->prepare(
        'INSERT INTO tache (liste_id, titre, description, priorite, statut, echeance)
        VALUES (:liste_id, :titre, :description, :priorite, :statut, :echeance)'
    );
    $requete->execute([
        'liste_id' => $listeId,
        'titre' => $titre,
        'description' => $description,
        'priorite' => $priorite,
        'statut' => 'a_faire',
        'echeance' => $echeance,
    ]);
}

function changerStatutTache(PDO $pdo, int $tacheId, int $utilisateurId, string $statut): void
{
    $requete = $pdo->prepare(
        'UPDATE tache AS t
        INNER JOIN liste AS l ON l.id = t.liste_id
        SET t.statut = :statut
        WHERE t.id = :tache_id AND l.utilisateur_id = :utilisateur_id'
    );
    $requete->execute([
        'statut' => $statut,
        'tache_id' => $tacheId,
        'utilisateur_id' => $utilisateurId,
    ]);
}

function supprimerTache(PDO $pdo, int $tacheId, int $utilisateurId): bool
{
    $requete = $pdo->prepare(
        'DELETE t
        FROM tache AS t
        INNER JOIN liste AS l ON l.id = t.liste_id
        WHERE t.id = :tache_id AND l.utilisateur_id = :utilisateur_id'
    );
    $requete->execute([
        'tache_id' => $tacheId,
        'utilisateur_id' => $utilisateurId,
    ]);

    return $requete->rowCount() > 0;
}

function utilisateurConnecte(): ?array
{
    $utilisateur = $_SESSION['utilisateur'] ?? null;

    if (
        !is_array($utilisateur)
        || !isset($utilisateur['id'], $utilisateur['identifiant'])
        || !is_int($utilisateur['id'])
        || $utilisateur['id'] < 1
        || !is_string($utilisateur['identifiant'])
    ) {
        return null;
    }

    return [
        'id' => $utilisateur['id'],
        'identifiant' => $utilisateur['identifiant'],
    ];
}

function rediriger(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function exigerConnexion(): void
{
    if (utilisateurConnecte() !== null) {
        return;
    }

    ajouterMessage('Connectez-vous pour accéder à cette page.');
    rediriger('connexion.php');
}

function exigerMethodePost(string $redirection = 'mes-listes.php'): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verifierJetonFormulaire();
        return;
    }

    ajouterMessage('Action non autorisée.', 'erreur');
    rediriger($redirection);
}

function lireId(int $source, string $nom): ?int
{
    $id = filter_input(
        $source,
        $nom,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    return is_int($id) ? $id : null;
}

function longueurTexte(string $texte): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($texte, 'UTF-8');
    }

    $longueur = preg_match_all('/./us', $texte);
    return $longueur === false ? strlen($texte) : $longueur;
}

function jetonFormulaire(): string
{
    return $_SESSION['jeton_formulaire'] ??= bin2hex(random_bytes(32));
}

function verifierJetonFormulaire(): void
{
    $jeton = $_POST['jeton_formulaire'] ?? null;
    if (!is_string($jeton) || !hash_equals(jetonFormulaire(), $jeton)) {
        http_response_code(403);
        exit('Ce formulaire a expiré. Rechargez la page du formulaire puis réessayez.');
    }
}

function estDateValide(string $date): bool
{
    $objetDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

    return $objetDate !== false && $objetDate->format('Y-m-d') === $date;
}

function afficherIntrouvable(): never
{
    http_response_code(404);
    require __DIR__ . '/../introuvable.php';
    exit;
}

function ajouterMessage(string $message, string $type = 'succes'): void
{
    $_SESSION['message_flash'] = [
        'texte' => $message,
        'type' => $type === 'erreur' ? 'erreur' : 'succes',
    ];
}

function afficherMessage(): void
{
    $message = $_SESSION['message_flash'] ?? null;
    unset($_SESSION['message_flash']);

    if (is_string($message)) {
        $texte = $message;
        $type = 'succes';
    } elseif (is_array($message) && isset($message['texte']) && is_string($message['texte'])) {
        $texte = $message['texte'];
        $type = ($message['type'] ?? 'succes') === 'erreur' ? 'erreur' : 'succes';
    } else {
        return;
    }

    $classe = $type === 'erreur' ? 'flash-message flash-error' : 'flash-message';
    $role = $type === 'erreur' ? 'alert' : 'status';
    ?>
    <p class="<?= $classe ?>" role="<?= $role ?>"><?= e($texte) ?></p>
    <?php
}
