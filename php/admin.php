<?php
session_start();
require_once __DIR__ . '/config.php';

$in = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $in['action'] ?? '';

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

if ($action === 'session') {
    reponse([
        'ok' => !empty($_SESSION['admin']),
        'csrf' => $_SESSION['csrf']
    ]);
}

if ($action === 'login') {
    $user = trim($in['user'] ?? '');
    $pass = (string)($in['pass'] ?? '');
    if ($user === ADMIN_USER && $pass === ADMIN_PASS) {
        $_SESSION['admin'] = true;
        reponse(['ok' => true, 'csrf' => $_SESSION['csrf']]);
    }
    reponse(['ok' => false, 'message' => 'Identifiant ou mot de passe incorrect.'], 401);
}

if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    reponse(['ok' => true]);
}

if (empty($_SESSION['admin'])) {
    reponse(['ok' => false, 'message' => 'Non autorisé.'], 403);
}

if (($in['csrf'] ?? '') !== $_SESSION['csrf']) {
    reponse(['ok' => false, 'message' => 'Jeton CSRF invalide.'], 403);
}

if ($action === 'liste') {
    reponse([
        'ok' => true,
        'commandes' => lire(F_COMMANDES),
        'plats' => lire(F_PLATS)
    ]);
}

if ($action === 'statut') {
    $id = (int)($in['id'] ?? 0);
    $statut = $in['statut'] ?? '';
    $valides = ['en_attente', 'en_preparation', 'livree', 'annulee'];
    if (!in_array($statut, $valides, true)) {
        reponse(['ok' => false, 'message' => 'Statut invalide.'], 400);
    }
    modifier(F_COMMANDES, function ($commandes) use ($id, $statut) {
        foreach ($commandes as &$c) {
            if ((int)$c['id'] === $id) {
                $c['statut'] = $statut;
            }
        }
        return $commandes;
    });
    reponse(['ok' => true]);
}

if ($action === 'toggle') {
    $id = (int)($in['id'] ?? 0);
    modifier(F_PLATS, function ($plats) use ($id) {
        foreach ($plats as &$p) {
            if ((int)$p['id'] === $id) {
                $p['disponible'] = empty($p['disponible']);
            }
        }
        return $plats;
    });
    reponse(['ok' => true]);
}

if ($action === 'supprimer') {
    $id = (int)($in['id'] ?? 0);
    modifier(F_PLATS, function ($plats) use ($id) {
        return array_values(array_filter($plats, fn($p) => (int)$p['id'] !== $id));
    });
    reponse(['ok' => true]);
}

if ($action === 'ajout') {
    $nom = trim($in['nom'] ?? '');
    $description = trim($in['description'] ?? '');
    $prix = (int)($in['prix'] ?? 0);
    $categorie = trim($in['categorie'] ?? '');

    if ($nom === '' || $prix <= 0 || $categorie === '') {
        reponse(['ok' => false, 'message' => 'Nom, prix valide et catégorie obligatoires.'], 400);
    }

    modifier(F_PLATS, function ($plats) use ($nom, $description, $prix, $categorie) {
        $maxId = 0;
        foreach ($plats as $p) {
            if ((int)$p['id'] > $maxId) {
                $maxId = (int)$p['id'];
            }
        }
        $plats[] = [
            'id' => $maxId + 1,
            'nom' => $nom,
            'description' => $description,
            'prix' => $prix,
            'categorie' => $categorie,
            'disponible' => true
        ];
        return $plats;
    });
    reponse(['ok' => true]);
}

reponse(['ok' => false, 'message' => 'Action inconnue.'], 400);
