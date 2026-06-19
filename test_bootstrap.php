<?php
/**
 * TEST-BOOTSTRAP (alleen voor lokaal testen door de ontwikkelaar)
 * --------------------------------------------------------------
 * Deze file zet een SQLite-database op met dezelfde structuur en
 * testdata als de echte MySQL-database, zodat de applicatie getest
 * kan worden zonder dat er een MySQL-server draait.
 *
 * De echte applicatie gebruikt gewoon config/database.php (MySQL).
 */

define('TEST_DB', __DIR__ . '/test_neuropraktijk.sqlite');

function maakTestVerbinding(): PDO
{
    $nieuw = !file_exists(TEST_DB);
    $db = new PDO('sqlite:' . TEST_DB);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    if ($nieuw) {
        $db->exec("CREATE TABLE behandelaars (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            naam TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            wachtwoord_hash TEXT NOT NULL,
            specialisme TEXT NOT NULL DEFAULT 'Neurochirurgie',
            aangemaakt_op TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )");
        $db->exec("CREATE TABLE spreekuren (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            naam TEXT NOT NULL,
            omschrijving TEXT,
            duur_minuten INTEGER NOT NULL DEFAULT 30,
            actief INTEGER NOT NULL DEFAULT 1
        )");
        $db->exec("CREATE TABLE afspraken (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            spreekuur_id INTEGER NOT NULL,
            patient_naam TEXT NOT NULL,
            patient_email TEXT NOT NULL,
            patient_telefoon TEXT NOT NULL,
            geboortedatum TEXT NOT NULL,
            gewenste_datum TEXT NOT NULL,
            gewenst_dagdeel TEXT NOT NULL,
            klacht TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'nieuw',
            notitie_arts TEXT,
            aangemaakt_op TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (spreekuur_id) REFERENCES spreekuren(id)
        )");

        // Beheerder. Wachtwoord = "Praktijk2025!"
        $hash = password_hash('Praktijk2025!', PASSWORD_BCRYPT);
        $stmt = $db->prepare("INSERT INTO behandelaars (naam, email, wachtwoord_hash, specialisme)
                              VALUES (?, ?, ?, ?)");
        $stmt->execute(['Dr. Bachtiar Burhani', 'b.burhani@praktijkburhani.nl', $hash, 'Neurochirurgie']);

        $spreekuren = [
            ['Eerste consult', 'Kennismaking en intake voor nieuwe patiënten met een verwijzing.', 45],
            ['Controle-afspraak', 'Vervolgafspraak na een eerdere behandeling of operatie.', 20],
            ['Tweede mening', 'Beoordeling van een diagnose of behandelplan van een andere arts.', 30],
            ['Nazorg operatie', 'Controle van het herstel na een neurochirurgische ingreep.', 30],
        ];
        $stmt = $db->prepare("INSERT INTO spreekuren (naam, omschrijving, duur_minuten) VALUES (?, ?, ?)");
        foreach ($spreekuren as $s) { $stmt->execute($s); }

        $afspraken = [
            [1, 'Karim El Amrani', 'karim.elamrani@example.nl', '0612345678', '1985-03-12', '2026-06-22', 'ochtend', 'Aanhoudende rugpijn met uitstraling naar het linkerbeen na een val.', 'nieuw'],
            [2, 'Sandra de Wit', 'sandra.dewit@example.nl', '0687654321', '1972-11-30', '2026-06-23', 'middag', 'Controle na hernia-operatie van vorig jaar.', 'bevestigd'],
            [3, 'Youssef Bakker', 'youssef.bakker@example.nl', '0698765432', '1990-07-08', '2026-06-25', 'ochtend', 'Tweede mening gevraagd over een geadviseerde nekoperatie.', 'nieuw'],
        ];
        $stmt = $db->prepare("INSERT INTO afspraken (spreekuur_id, patient_naam, patient_email, patient_telefoon, geboortedatum, gewenste_datum, gewenst_dagdeel, klacht, status) VALUES (?,?,?,?,?,?,?,?,?)");
        foreach ($afspraken as $a) { $stmt->execute($a); }
    }
    return $db;
}
