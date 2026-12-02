<?php
// Stockage dans des fichiers JSON (dossier data/), sans base de données
const ADMIN_USER = 'admin';
const ADMIN_PASS = 'admin123'; // à changer !

const DATA_DIR = __DIR__ . '/../data/';
const F_PLATS = DATA_DIR . 'plats.json';
const F_COMMANDES = DATA_DIR . 'commandes.json';

header('Content-Type: application/json; charset=utf-8');

function reponse($donnees, $code = 200)
{
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

function initialiser()
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }
    if (!file_exists(F_PLATS)) {
        $plats = [
            ['id' => 1, 'nom' => 'Poulet braisé', 'description' => 'Poulet grillé, oignons et piment, servi avec attiéké', 'prix' => 3500, 'categorie' => 'Plat', 'disponible' => true],
            ['id' => 2, 'nom' => 'Poisson capitaine', 'description' => 'Capitaine braisé, sauce tomate, banane plantain', 'prix' => 4500, 'categorie' => 'Plat', 'disponible' => true],
            ['id' => 3, 'nom' => 'Alloco poulet', 'description' => 'Bananes plantain frites et poulet mariné', 'prix' => 2500, 'categorie' => 'Plat', 'disponible' => true],
            ['id' => 4, 'nom' => 'Salade fraîcheur', 'description' => 'Légumes de saison, avocat, vinaigrette maison', 'prix' => 1500, 'categorie' => 'Entrée', 'disponible' => true],
            ['id' => 5, 'nom' => 'Gâteau chocolat', 'description' => 'Fondant au chocolat noir', 'prix' => 1200, 'categorie' => 'Dessert', 'disponible' => true],
            ['id' => 6, 'nom' => 'Jus de gingembre', 'description' => 'Pressé maison, bien frais', 'prix' => 500, 'categorie' => 'Boisson', 'disponible' => true],
        ];
        file_put_contents(F_PLATS, json_encode($plats, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    if (!file_exists(F_COMMANDES)) {
        file_put_contents(F_COMMANDES, '[]');
    }
    if (!file_exists(DATA_DIR . '.htaccess')) {
        file_put_contents(DATA_DIR . '.htaccess', "Require all denied\n");
    }
}
initialiser();

function lire($fichier)
{
    $d = json_decode(file_get_contents($fichier), true);
    return is_array($d) ? $d : [];
}

function modifier($fichier, callable $fn)
{
    $h = fopen($fichier, 'c+');
    flock($h, LOCK_EX);
    $data = json_decode(stream_get_contents($h), true);
    $data = $fn(is_array($data) ? $data : []);
    ftruncate($h, 0);
    rewind($h);
    fwrite($h, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($h);
    flock($h, LOCK_UN);
    fclose($h);
}
