<?php
/**
 * WEBSERVICE - Afspraken API
 * ============================================================
 * Dit is de webservice van de applicatie. Het verwerkt verzoeken
 * en geeft antwoorden terug in JSON-formaat.
 *
 * Endpoints:
 *   GET  api/afspraken.php?actie=spreekuren   -> lijst met spreekuren
 *   POST api/afspraken.php?actie=aanvragen    -> nieuwe afspraak aanvragen
 *   GET  api/afspraken.php?actie=lijst        -> alle afspraken (alleen ingelogd)
 *   POST api/afspraken.php?actie=status       -> status wijzigen (alleen ingelogd)
 * ============================================================
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functies.php';

session_start();

$db     = maakVerbinding();
$actie  = $_GET['actie'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($actie) {

    // --------------------------------------------------------
    // Lijst met beschikbare spreekuren ophalen (openbaar)
    // --------------------------------------------------------
    case 'spreekuren':
        $stmt = $db->query('SELECT id, naam, omschrijving, duur_minuten
                            FROM spreekuren WHERE actief = 1 ORDER BY id');
        jsonAntwoord([
            'succes'     => true,
            'spreekuren' => $stmt->fetchAll(),
        ]);
        break;

    // --------------------------------------------------------
    // Nieuwe afspraak aanvragen (openbaar)
    // --------------------------------------------------------
    case 'aanvragen':
        if ($method !== 'POST') {
            jsonAntwoord(['succes' => false, 'fout' => 'Alleen POST toegestaan.'], 405);
        }

        // Gegevens inlezen (zowel form-data als JSON ondersteund)
        $invoer = $_POST;
        if (empty($invoer)) {
            $invoer = json_decode(file_get_contents('php://input'), true) ?? [];
        }

        // Validatie van alle verplichte velden
        $fouten = [];
        $velden = ['spreekuur_id', 'patient_naam', 'patient_email',
                   'patient_telefoon', 'geboortedatum', 'gewenste_datum',
                   'gewenst_dagdeel', 'klacht'];

        foreach ($velden as $veld) {
            if (empty(trim($invoer[$veld] ?? ''))) {
                $fouten[] = "Het veld '$veld' is verplicht.";
            }
        }

        if (!empty($invoer['patient_email']) && !geldigeEmail($invoer['patient_email'])) {
            $fouten[] = 'Het e-mailadres is ongeldig.';
        }

        if (!in_array($invoer['gewenst_dagdeel'] ?? '', ['ochtend', 'middag'], true)) {
            $fouten[] = 'Kies ochtend of middag.';
        }

        // Controleer dat de gewenste datum niet in het verleden ligt
        if (!empty($invoer['gewenste_datum']) && $invoer['gewenste_datum'] < date('Y-m-d')) {
            $fouten[] = 'De gewenste datum mag niet in het verleden liggen.';
        }

        if (!empty($fouten)) {
            jsonAntwoord(['succes' => false, 'fouten' => $fouten], 422);
        }

        // Opslaan met een prepared statement (veilig tegen SQL-injectie)
        $sql = 'INSERT INTO afspraken
                (spreekuur_id, patient_naam, patient_email, patient_telefoon,
                 geboortedatum, gewenste_datum, gewenst_dagdeel, klacht)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            (int) $invoer['spreekuur_id'],
            trim($invoer['patient_naam']),
            trim($invoer['patient_email']),
            trim($invoer['patient_telefoon']),
            $invoer['geboortedatum'],
            $invoer['gewenste_datum'],
            $invoer['gewenst_dagdeel'],
            trim($invoer['klacht']),
        ]);

        jsonAntwoord([
            'succes'  => true,
            'bericht' => 'Uw afspraakaanvraag is ontvangen. U krijgt zo snel mogelijk bericht.',
            'id'      => (int) $db->lastInsertId(),
        ], 201);
        break;

    // --------------------------------------------------------
    // Alle afspraken ophalen (alleen voor ingelogde behandelaar)
    // --------------------------------------------------------
    case 'lijst':
        if (!isset($_SESSION['behandelaar_id'])) {
            jsonAntwoord(['succes' => false, 'fout' => 'Niet ingelogd.'], 401);
        }

        $filter = $_GET['status'] ?? '';
        if ($filter !== '' && in_array($filter, ['nieuw','bevestigd','geweigerd','afgerond'], true)) {
            $stmt = $db->prepare('SELECT a.*, s.naam AS spreekuur_naam
                                  FROM afspraken a
                                  JOIN spreekuren s ON s.id = a.spreekuur_id
                                  WHERE a.status = ?
                                  ORDER BY a.gewenste_datum');
            $stmt->execute([$filter]);
        } else {
            $stmt = $db->query('SELECT a.*, s.naam AS spreekuur_naam
                                FROM afspraken a
                                JOIN spreekuren s ON s.id = a.spreekuur_id
                                ORDER BY a.gewenste_datum');
        }

        jsonAntwoord(['succes' => true, 'afspraken' => $stmt->fetchAll()]);
        break;

    // --------------------------------------------------------
    // Status van een afspraak wijzigen (alleen ingelogd)
    // --------------------------------------------------------
    case 'status':
        if (!isset($_SESSION['behandelaar_id'])) {
            jsonAntwoord(['succes' => false, 'fout' => 'Niet ingelogd.'], 401);
        }
        if ($method !== 'POST') {
            jsonAntwoord(['succes' => false, 'fout' => 'Alleen POST toegestaan.'], 405);
        }

        $id            = (int) ($_POST['id'] ?? 0);
        $nieuweStatus  = $_POST['status'] ?? '';
        $notitie       = trim($_POST['notitie'] ?? '');

        if ($id <= 0 || !in_array($nieuweStatus, ['nieuw','bevestigd','geweigerd','afgerond'], true)) {
            jsonAntwoord(['succes' => false, 'fout' => 'Ongeldige gegevens.'], 422);
        }

        $stmt = $db->prepare('UPDATE afspraken SET status = ?, notitie_arts = ? WHERE id = ?');
        $stmt->execute([$nieuweStatus, $notitie, $id]);

        jsonAntwoord(['succes' => true, 'bericht' => 'Status bijgewerkt.']);
        break;

    // --------------------------------------------------------
    // Onbekende actie
    // --------------------------------------------------------
    default:
        jsonAntwoord(['succes' => false, 'fout' => 'Onbekende actie.'], 404);
}
