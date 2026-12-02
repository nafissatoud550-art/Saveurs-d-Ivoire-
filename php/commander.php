<?php
require_once __DIR__ . '/config.php';

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) {
    reponse(['ok' => false, 'message' => 'Requête invalide.'], 400);
}

$client = trim($in['client'] ?? '');
$telephone = trim($in['telephone'] ?? '');
$adresse = trim($in['adresse'] ?? '');
$items = $in['items'] ?? [];

if ($client === '' || $telephone === '' || $adresse === '' || !is_array($items) || count($items) === 0) {
    reponse(['ok' => false, 'message' => 'Veuillez remplir tous les champs et ajouter au moins un plat.'], 400);
}

$plats = lire(F_PLATS);
$catalogue = [];
foreach ($plats as $p) {
    if (!empty($p['disponible'])) {
        $catalogue[(int)$p['id']] = $p;
    }
}

$articles = [];
$total = 0;

foreach ($items as $it) {
    $id = (int)($it['id'] ?? 0);
    $qte = (int)($it['quantite'] ?? 0);
    if ($qte > 0 && isset($catalogue[$id])) {
        $plat = $catalogue[$id];
        $articles[] = [
            'id' => $id,
            'nom' => $plat['nom'],
            'prix' => (int)$plat['prix'],
            'quantite' => $qte
        ];
        $total += (int)$plat['prix'] * $qte;
    }
}

if (count($articles) === 0) {
    reponse(['ok' => false, 'message' => 'Aucun plat valide dans le panier.'], 400);
}

$commandeId = 1;
modifier(F_COMMANDES, function ($commandes) use ($client, $telephone, $adresse, $articles, $total, &$commandeId) {
    $maxId = 0;
    foreach ($commandes as $c) {
        if ((int)$c['id'] > $maxId) {
            $maxId = (int)$c['id'];
        }
    }
    $commandeId = $maxId + 1;
    array_unshift($commandes, [
        'id' => $commandeId,
        'date' => date('d/m/Y H:i'),
        'client' => $client,
        'telephone' => $telephone,
        'adresse' => $adresse,
        'articles' => $articles,
        'total' => $total,
        'statut' => 'en_attente'
    ]);
    return $commandes;
});

reponse(['ok' => true, 'message' => "Commande #$commandeId enregistrée avec succès !"]);
