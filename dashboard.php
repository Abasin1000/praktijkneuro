<?php
/**
 * Dashboard voor de behandelaar.
 * Toont alle afspraakaanvragen en laat de status wijzigen.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functies.php';

vereisLogin(); // stuurt door naar login als je niet ingelogd bent

$db = maakVerbinding();

// Statistieken voor bovenin
$tellingen = $db->query(
    "SELECT status, COUNT(*) AS aantal FROM afspraken GROUP BY status"
)->fetchAll(PDO::FETCH_KEY_PAIR);

$totaal    = array_sum($tellingen);
$nieuw     = $tellingen['nieuw']     ?? 0;
$bevestigd = $tellingen['bevestigd'] ?? 0;
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Praktijk Burhani</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/stijl.css">
</head>
<body class="admin-body">

<header class="admin-header">
    <div class="nav">
        <span class="logo"><span class="mark">B</span> Praktijk Burhani</span>
        <div class="nav-links">
            <span>Ingelogd als <strong><?= veilig($_SESSION['behandelaar_naam']) ?></strong></span>
            <a href="../index.php">Website</a>
            <a href="logout.php">Uitloggen</a>
        </div>
    </div>
</header>

<div class="container" style="padding-top:40px; padding-bottom:60px;">
    <h1 style="margin-bottom:8px;">Afspraakaanvragen</h1>
    <p style="color:var(--tekst-zacht); margin-bottom:32px;">
        Beheer hier alle binnengekomen aanvragen.
    </p>

    <!-- Statistieken -->
    <div class="stat-rij">
        <div class="stat"><div class="getal"><?= $totaal ?></div><div class="label">Totaal aanvragen</div></div>
        <div class="stat"><div class="getal"><?= $nieuw ?></div><div class="label">Nieuw / te behandelen</div></div>
        <div class="stat"><div class="getal"><?= $bevestigd ?></div><div class="label">Bevestigd</div></div>
    </div>

    <!-- Filters -->
    <div class="filters">
        <button class="filter-knop actief" data-status="">Alle</button>
        <button class="filter-knop" data-status="nieuw">Nieuw</button>
        <button class="filter-knop" data-status="bevestigd">Bevestigd</button>
        <button class="filter-knop" data-status="geweigerd">Geweigerd</button>
        <button class="filter-knop" data-status="afgerond">Afgerond</button>
    </div>

    <!-- Tabel wordt door JavaScript gevuld -->
    <table class="afspraken-tabel">
        <thead>
            <tr>
                <th>Patiënt</th>
                <th>Consult</th>
                <th>Klacht</th>
                <th>Gewenst</th>
                <th>Status</th>
                <th>Actie</th>
            </tr>
        </thead>
        <tbody id="afspraken-body">
            <tr><td colspan="6" style="text-align:center;">Laden…</td></tr>
        </tbody>
    </table>
</div>

<script src="../assets/js/admin.js"></script>
</body>
</html>
