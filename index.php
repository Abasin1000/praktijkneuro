<?php
require_once __DIR__ . '/includes/functies.php';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktijk Burhani — Neurochirurgie</title>
    <meta name="description" content="Neurochirurgische praktijk van dr. Bachtiar Burhani. Vraag eenvoudig online een consult aan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/stijl.css">
</head>
<body>

<header class="site-header">
    <nav class="nav">
        <a href="index.php" class="logo">
            <span class="mark">B</span>
            Praktijk Burhani
        </a>
        <div class="nav-links">
            <a href="#spreekuren">Spreekuren</a>
            <a href="#over">Over de praktijk</a>
            <a href="#afspraak">Afspraak</a>
            <a href="admin/login.php" class="nav-cta">Inloggen praktijk</a>
        </div>
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <p class="eyebrow">Neurochirurgie · Verwijzing nodig</p>
        <h1>Deskundige zorg voor hersenen, ruggenmerg en zenuwen</h1>
        <p>De praktijk van dr. Bachtiar Burhani biedt persoonlijke neurochirurgische
           zorg. Vraag online een consult aan en wij nemen zo snel mogelijk contact
           met u op.</p>
        <a href="#afspraak" class="btn btn-primair">Afspraak aanvragen</a>
        <a href="#spreekuren" class="btn btn-secundair">Bekijk spreekuren</a>
    </div>
</section>

<!-- SPREEKUREN -->
<section id="spreekuren">
    <div class="container">
        <div class="sectie-titel">
            <span class="eyebrow">Ons aanbod</span>
            <h2>Spreekuren</h2>
        </div>
        <!-- Deze kaarten worden door JavaScript uit de webservice geladen -->
        <div class="kaarten" id="spreekuren-lijst">
            <p style="text-align:center; color:var(--tekst-zacht);">Spreekuren laden…</p>
        </div>
    </div>
</section>

<!-- OVER -->
<section id="over" class="over">
    <div class="container">
        <div class="over-grid">
            <div class="foto">
                Dr. Bachtiar Burhani<br>Neurochirurg
            </div>
            <div>
                <h2>Over de praktijk</h2>
                <p>Dr. Bachtiar Burhani is een ervaren neurochirurg met een focus op
                   aandoeningen van de wervelkolom en het zenuwstelsel. In de praktijk
                   staat persoonlijke aandacht voorop: u bent geen nummer.</p>
                <p>Voor een eerste consult heeft u een verwijzing van uw huisarts of
                   medisch specialist nodig. Twijfelt u of uw klacht hier thuishoort?
                   Vraag gerust een afspraak aan, dan kijken wij met u mee.</p>
            </div>
        </div>
    </div>
</section>

<!-- AFSPRAAK FORMULIER -->
<section id="afspraak" class="formulier-sectie">
    <div class="container">
        <div class="sectie-titel">
            <span class="eyebrow">In een paar stappen</span>
            <h2>Afspraak aanvragen</h2>
        </div>

        <form class="formulier" id="afspraak-formulier" novalidate>
            <div class="melding" id="formulier-melding"></div>

            <div class="veld">
                <label for="spreekuur_id">Type consult</label>
                <select id="spreekuur_id" name="spreekuur_id" required>
                    <option value="">— Kies een spreekuur —</option>
                </select>
            </div>

            <div class="veld-rij">
                <div class="veld">
                    <label for="patient_naam">Volledige naam</label>
                    <input type="text" id="patient_naam" name="patient_naam" required>
                </div>
                <div class="veld">
                    <label for="geboortedatum">Geboortedatum</label>
                    <input type="date" id="geboortedatum" name="geboortedatum" required>
                </div>
            </div>

            <div class="veld-rij">
                <div class="veld">
                    <label for="patient_email">E-mailadres</label>
                    <input type="email" id="patient_email" name="patient_email" required>
                </div>
                <div class="veld">
                    <label for="patient_telefoon">Telefoonnummer</label>
                    <input type="tel" id="patient_telefoon" name="patient_telefoon" required>
                </div>
            </div>

            <div class="veld-rij">
                <div class="veld">
                    <label for="gewenste_datum">Gewenste datum</label>
                    <input type="date" id="gewenste_datum" name="gewenste_datum" required>
                </div>
                <div class="veld">
                    <label for="gewenst_dagdeel">Dagdeel</label>
                    <select id="gewenst_dagdeel" name="gewenst_dagdeel" required>
                        <option value="">— Kies —</option>
                        <option value="ochtend">Ochtend</option>
                        <option value="middag">Middag</option>
                    </select>
                </div>
            </div>

            <div class="veld">
                <label for="klacht">Korte omschrijving van uw klacht</label>
                <textarea id="klacht" name="klacht" required
                          placeholder="Beschrijf kort uw klacht of de reden van uw bezoek."></textarea>
            </div>

            <button type="submit" class="btn btn-primair" style="width:100%;">
                Afspraak aanvragen
            </button>
        </form>
    </div>
</section>

<!-- FOOTER -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4>Praktijk Burhani</h4>
                <p>Neurochirurgische praktijk van dr. Bachtiar Burhani.
                   Persoonlijke zorg voor hersenen, ruggenmerg en zenuwen.</p>
            </div>
            <div>
                <h4>Contact</h4>
                <p>Gezondheidslaan 12<br>5000 AB Tilburg<br>013 — 123 45 67</p>
            </div>
            <div>
                <h4>Openingstijden</h4>
                <p>Ma t/m vr<br>08:30 — 16:30 uur</p>
            </div>
        </div>
        <div class="footer-onder">
            © 2026 Praktijk Burhani · Website gebouwd door Aba Burhani
        </div>
    </div>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>
