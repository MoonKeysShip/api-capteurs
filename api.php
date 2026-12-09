<?php
// Mini API JSON : php -S localhost:8000 api.php puis http://localhost:8000

$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// La page web (index.html) est servie telle quelle par le serveur PHP.
if ($chemin === '' || is_file(__DIR__ . '/' . $chemin)) {
    return false;
}

$capteurs = [
    ['id' => 1, 'nom' => 'Température salle S206', 'valeur' => 21.5, 'unite' => '°C', 'actif' => true],
    ['id' => 2, 'nom' => 'Humidité salle S206', 'valeur' => 48, 'unite' => '%', 'actif' => true],
    ['id' => 3, 'nom' => 'CO2 salle S206', 'valeur' => 820, 'unite' => 'ppm', 'actif' => false],
    ['id' => 4, 'nom' => 'Luminosité salle S206', 'valeur' => 350, 'unite' => 'lx', 'actif' => true],
];

if ($chemin === 'capteurs') {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(200);
    echo json_encode($capteurs);
    exit;
}

$morceaux = explode('/', $chemin);

if ($morceaux[0] === 'capteurs' && count($morceaux) === 2) {
    header('Content-Type: application/json; charset=utf-8');

    foreach ($capteurs as $capteur) {
        if ($capteur['id'] === (int) $morceaux[1]) {
            http_response_code(200);
            echo json_encode($capteur);
            exit;
        }
    }

    http_response_code(404);
    echo json_encode(['erreur' => 'Capteur introuvable']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
http_response_code(404);
echo json_encode(['erreur' => 'Route inconnue']);