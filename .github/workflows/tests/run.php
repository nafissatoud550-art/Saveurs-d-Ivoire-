<?php
$fichiersPhp = [
    __DIR__ . '/../php/config.php',
    __DIR__ . '/../php/menu.php',
    __DIR__ . '/../php/commander.php',
    __DIR__ . '/../php/admin.php',
];

foreach ($fichiersPhp as $fichier) {
    if (!file_exists($fichier)) {
        fwrite(STDERR, "Fichier manquant : $fichier\n");
        exit(1);
    }
}

echo "Tous les fichiers PHP requis sont presents.\n";
exit(0);