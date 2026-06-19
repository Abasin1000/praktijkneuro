<?php
/**
 * Databaseconfiguratie
 * --------------------------------------------------
 * Pas deze gegevens aan als je een andere server gebruikt.
 * Standaard ingesteld voor XAMPP (lokaal: gebruiker root, geen wachtwoord).
 */

define('DB_HOST', 'localhost');
define('DB_NAAM', 'neuropraktijk');
define('DB_GEBRUIKER', 'root');
define('DB_WACHTWOORD', '');

/**
 * Maakt een PDO-verbinding met de database.
 * Bij een fout wordt het script netjes gestopt met een melding.
 *
 * @return PDO
 */
function maakVerbinding(): PDO
{
    // --- Testmodus: als de omgevingsvariabele NEURO_TEST aanstaat,
    //     gebruik dan de lokale SQLite-testdatabase. In productie
    //     (op school/XAMPP) staat dit uit en wordt gewoon MySQL gebruikt.
    if (getenv('NEURO_TEST') === '1') {
        require_once __DIR__ . '/../test_bootstrap.php';
        return maakTestVerbinding();
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAAM . ';charset=utf8mb4';

    $opties = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        return new PDO($dsn, DB_GEBRUIKER, DB_WACHTWOORD, $opties);
    } catch (PDOException $e) {
        // In productie tonen we geen technische details aan de gebruiker.
        http_response_code(500);
        die('Er kon geen verbinding met de database worden gemaakt.');
    }
}
