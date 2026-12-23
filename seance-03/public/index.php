<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/actions.php';
require_once __DIR__ . '/../src/router.php';

$routes = require __DIR__ . '/../src/routes.php';

register_shutdown_function(static function (): void {
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $methode = $_SERVER['REQUEST_METHOD'] ?? '-';
    $code = http_response_code() ?: 200;
    $ligne = date('Y-m-d H:i:s') . ' ' . $methode . ' ' . $chemin . ' ' . $code . PHP_EOL;

    $dossier = dirname(RACINE . '/data/acces.log');
    if (!is_dir($dossier)) {
        mkdir($dossier, 0777, true);
    }

    file_put_contents(RACINE . '/data/acces.log', $ligne, FILE_APPEND | LOCK_EX);
});

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
