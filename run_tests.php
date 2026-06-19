<?php
/**
 * GEAUTOMATISEERDE TESTS
 * ======================================================
 * Test de kernlogica van de webservice tegen een SQLite-testdatabase.
 * Uitvoeren met: php run_tests.php
 */

require_once __DIR__ . '/test_bootstrap.php';
require_once __DIR__ . '/includes/functies.php';

// Verse testdatabase
if (file_exists(TEST_DB)) { unlink(TEST_DB); }
$db = maakTestVerbinding();

$geslaagd = 0;
$gefaald  = 0;

function test(string $naam, bool $voorwaarde) {
    global $geslaagd, $gefaald;
    if ($voorwaarde) {
        echo "  [OK]   $naam\n";
        $geslaagd++;
    } else {
        echo "  [FOUT] $naam\n";
        $gefaald++;
    }
}

echo "\n=== TESTS WEBSERVICE PRAKTIJK BURHANI ===\n\n";

// ----------------------------------------------------------
echo "Groep 1: Hulpfuncties\n";
test('veilig() maakt < onschadelijk', veilig('<script>') === '&lt;script&gt;');
test('geldigeEmail() keurt goed adres goed', geldigeEmail('test@voorbeeld.nl') === true);
test('geldigeEmail() weigert fout adres', geldigeEmail('geen-email') === false);
test('statusLabel() vertaalt nieuw', statusLabel('nieuw') === 'Nieuw');

// ----------------------------------------------------------
echo "\nGroep 2: Database & testdata\n";
$aantalSpreekuren = $db->query("SELECT COUNT(*) FROM spreekuren")->fetchColumn();
test('Er zijn 4 spreekuren geladen', (int)$aantalSpreekuren === 4);

$aantalAfspraken = $db->query("SELECT COUNT(*) FROM afspraken")->fetchColumn();
test('Er zijn 3 testafspraken geladen', (int)$aantalAfspraken === 3);

$arts = $db->query("SELECT * FROM behandelaars LIMIT 1")->fetch();
test('Beheerdersaccount bestaat', $arts !== false);
test('Wachtwoord-verificatie werkt', password_verify('Praktijk2025!', $arts['wachtwoord_hash']));
test('Fout wachtwoord wordt geweigerd', !password_verify('fout', $arts['wachtwoord_hash']));

// ----------------------------------------------------------
echo "\nGroep 3: Afspraak aanmaken (zoals de webservice doet)\n";

// Simuleer een geldige aanvraag
function valideerAanvraag(array $invoer): array {
    $fouten = [];
    $velden = ['spreekuur_id','patient_naam','patient_email','patient_telefoon',
               'geboortedatum','gewenste_datum','gewenst_dagdeel','klacht'];
    foreach ($velden as $v) {
        if (empty(trim((string)($invoer[$v] ?? '')))) { $fouten[] = "veld $v leeg"; }
    }
    if (!empty($invoer['patient_email']) && !geldigeEmail($invoer['patient_email'])) {
        $fouten[] = 'email ongeldig';
    }
    if (!in_array($invoer['gewenst_dagdeel'] ?? '', ['ochtend','middag'], true)) {
        $fouten[] = 'dagdeel ongeldig';
    }
    if (!empty($invoer['gewenste_datum']) && $invoer['gewenste_datum'] < date('Y-m-d')) {
        $fouten[] = 'datum verleden';
    }
    return $fouten;
}

$geldig = [
    'spreekuur_id' => 1, 'patient_naam' => 'Test Patiënt',
    'patient_email' => 'test@voorbeeld.nl', 'patient_telefoon' => '0612345678',
    'geboortedatum' => '1990-01-01', 'gewenste_datum' => date('Y-m-d', strtotime('+5 days')),
    'gewenst_dagdeel' => 'ochtend', 'klacht' => 'Testklacht',
];
test('Geldige aanvraag heeft geen fouten', count(valideerAanvraag($geldig)) === 0);

$leeg = $geldig; $leeg['patient_naam'] = '';
test('Lege naam wordt afgekeurd', count(valideerAanvraag($leeg)) > 0);

$foutMail = $geldig; $foutMail['patient_email'] = 'kapot';
test('Ongeldige e-mail wordt afgekeurd', count(valideerAanvraag($foutMail)) > 0);

$verleden = $geldig; $verleden['gewenste_datum'] = '2020-01-01';
test('Datum in verleden wordt afgekeurd', count(valideerAanvraag($verleden)) > 0);

$foutDagdeel = $geldig; $foutDagdeel['gewenst_dagdeel'] = 'avond';
test('Ongeldig dagdeel wordt afgekeurd', count(valideerAanvraag($foutDagdeel)) > 0);

// Echt invoegen en terugvinden
$stmt = $db->prepare("INSERT INTO afspraken (spreekuur_id,patient_naam,patient_email,patient_telefoon,geboortedatum,gewenste_datum,gewenst_dagdeel,klacht) VALUES (?,?,?,?,?,?,?,?)");
$stmt->execute([$geldig['spreekuur_id'],$geldig['patient_naam'],$geldig['patient_email'],$geldig['patient_telefoon'],$geldig['geboortedatum'],$geldig['gewenste_datum'],$geldig['gewenst_dagdeel'],$geldig['klacht']]);
$nieuwId = $db->lastInsertId();
test('Nieuwe afspraak krijgt een ID', $nieuwId > 0);

$opgehaald = $db->query("SELECT * FROM afspraken WHERE id = $nieuwId")->fetch();
test('Nieuwe afspraak is terug te vinden', $opgehaald['patient_naam'] === 'Test Patiënt');
test('Nieuwe afspraak heeft status nieuw', $opgehaald['status'] === 'nieuw');

// ----------------------------------------------------------
echo "\nGroep 4: Status wijzigen\n";
$stmt = $db->prepare("UPDATE afspraken SET status = ? WHERE id = ?");
$stmt->execute(['bevestigd', $nieuwId]);
$na = $db->query("SELECT status FROM afspraken WHERE id = $nieuwId")->fetchColumn();
test('Status wordt bevestigd', $na === 'bevestigd');

// Filteren op status
$bevestigd = $db->query("SELECT COUNT(*) FROM afspraken WHERE status = 'bevestigd'")->fetchColumn();
test('Filter op bevestigd geeft minstens 1 resultaat', (int)$bevestigd >= 1);

// ----------------------------------------------------------
echo "\nGroep 5: Beveiliging (SQL-injectie)\n";
$kwaad = "Robert'); DROP TABLE afspraken;--";
$stmt = $db->prepare("INSERT INTO afspraken (spreekuur_id,patient_naam,patient_email,patient_telefoon,geboortedatum,gewenste_datum,gewenst_dagdeel,klacht) VALUES (?,?,?,?,?,?,?,?)");
$stmt->execute([1, $kwaad, 'x@x.nl', '06', '1990-01-01', date('Y-m-d', strtotime('+1 day')), 'ochtend', 'test']);
$tabelBestaatNog = $db->query("SELECT COUNT(*) FROM afspraken")->fetchColumn();
test('Tabel bestaat nog na injectiepoging (prepared statement werkt)', $tabelBestaatNog > 0);
$opgeslagenNaam = $db->query("SELECT patient_naam FROM afspraken WHERE patient_email = 'x@x.nl'")->fetchColumn();
test('Kwaadaardige invoer is als gewone tekst opgeslagen', $opgeslagenNaam === $kwaad);

// ----------------------------------------------------------
echo "\n=== RESULTAAT ===\n";
echo "Geslaagd: $geslaagd\n";
echo "Gefaald:  $gefaald\n";
echo $gefaald === 0 ? "\nALLE TESTS GESLAAGD\n\n" : "\nER ZIJN TESTS GEFAALD\n\n";

// Opruimen
if (file_exists(TEST_DB)) { unlink(TEST_DB); }
exit($gefaald === 0 ? 0 : 1);
