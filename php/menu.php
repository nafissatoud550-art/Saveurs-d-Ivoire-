<?php
require_once __DIR__ . '/config.php';

$plats = lire(F_PLATS);
$menu = [];

foreach ($plats as $p) {
    if (!empty($p['disponible'])) {
        $cat = $p['categorie'] ?? 'Autres';
        $menu[$cat][] = $p;
    }
}

reponse(['ok' => true, 'menu' => $menu]);
