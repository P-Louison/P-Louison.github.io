<?php

$projectRoot = dirname(__DIR__);
$outputDirectory = $projectRoot . '/dist';
$stylesheetDirectory = $outputDirectory . '/assets/css';

if (!is_dir($stylesheetDirectory) && !mkdir($stylesheetDirectory, 0777, true) && !is_dir($stylesheetDirectory)) {
    throw new RuntimeException('Impossible de créer le dossier de publication : ' . $stylesheetDirectory);
}

ob_start();
require $projectRoot . '/portfolio.php';
$html = ob_get_clean();

if (file_put_contents($outputDirectory . '/index.html', $html) === false) {
    throw new RuntimeException('Impossible de générer la page HTML dans le dossier dist.');
}

if (file_put_contents($projectRoot . '/index.html', $html) === false) {
    throw new RuntimeException('Impossible de générer la page HTML à la racine du projet.');
}

if (!copy($projectRoot . '/assets/css/style.css', $stylesheetDirectory . '/style.css')) {
    throw new RuntimeException('Impossible de copier la feuille de style dans le dossier dist.');
}

echo "Site généré dans le dossier dist.\n";
