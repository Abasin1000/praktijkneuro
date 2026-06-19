<?php
/**
 * Hulpscript: maakt een verse wachtwoordhash voor het beheerdersaccount.
 * --------------------------------------------------------------------
 * Gebruik dit als inloggen niet werkt door een verschil in PHP-versie.
 *
 * 1. Open dit bestand in de browser: http://localhost/neuropraktijk/maak_wachtwoord.php
 * 2. Kopieer de getoonde SQL-regel.
 * 3. Voer die regel uit in phpMyAdmin.
 *
 * Verwijder dit bestand daarna van een echte (productie)server!
 */

$wachtwoord = 'Praktijk2025!';
$hash = password_hash($wachtwoord, PASSWORD_BCRYPT);

header('Content-Type: text/plain; charset=utf-8');
echo "Wachtwoord: $wachtwoord\n";
echo "Nieuwe hash: $hash\n\n";
echo "Voer deze SQL uit in phpMyAdmin om het wachtwoord bij te werken:\n\n";
echo "UPDATE behandelaars SET wachtwoord_hash = '$hash' "
   . "WHERE email = 'b.burhani@praktijkburhani.nl';\n";
