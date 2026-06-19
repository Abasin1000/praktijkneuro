# Praktijk Burhani — Patiëntenportaal

Een webapplicatie voor de neurochirurgische praktijk van **dr. Bachtiar Burhani**.
Patiënten kunnen online een afspraak aanvragen; de arts beheert de aanvragen via
een afgeschermd dashboard.

Gemaakt als proeftaak / eindopdracht voor **Webdeveloper (MBO 4 ICT)**.
Door: **Aba Burhani**

---

## Inhoud

- [Over het project](#over-het-project)
- [Gebruikte technieken](#gebruikte-technieken)
- [Functies](#functies)
- [Installatie](#installatie)
- [Inloggen](#inloggen)
- [De webservice (API)](#de-webservice-api)
- [Mappenstructuur](#mappenstructuur)
- [Testen](#testen)
- [Beveiliging](#beveiliging)

---

## Over het project

De praktijk kreeg veel telefoontjes voor het maken van afspraken. Met dit
patiëntenportaal kunnen patiënten **zelf online een afspraak aanvragen**. De arts
ziet alle aanvragen in één overzicht en kan de status aanpassen
(nieuw, bevestigd, geweigerd, afgerond).

De applicatie bestaat uit twee delen:

- **De voorkant** (wat de bezoeker ziet): HTML, CSS en JavaScript.
- **De webservice** (de achterkant): een PHP-API die de aanvragen verwerkt en
  in een MySQL-database opslaat.

---

## Gebruikte technieken

| Techniek | Waarvoor |
|----------|----------|
| HTML5 | Structuur van de pagina's |
| CSS3 | Opmaak, eigen stijl, responsive |
| JavaScript | Communicatie met de webservice (fetch / AJAX) |
| PHP 8 | De webservice (API) en het login-systeem |
| MySQL | Database, benaderd via PDO met prepared statements |

---

## Functies

- Patiënt vraagt online een afspraak aan
- Controle van de invoer met duidelijke foutmeldingen
- Bevestiging in beeld na een geslaagde aanvraag
- Veilige login voor de arts (versleuteld wachtwoord)
- Dashboard met overzicht, statistieken en filters
- Status van een aanvraag aanpassen
- Werkt op desktop én mobiel (responsive)

---

## Installatie

Je hebt **XAMPP** nodig (Apache + MySQL).

1. Installeer XAMPP en start **Apache** en **MySQL**.
2. Plaats de map `praktijkneuro` (deze map) in `C:\xampp\htdocs`.
3. Open phpMyAdmin: `http://localhost/phpmyadmin`.
4. Maak een database `neuropraktijk` aan (of laat het importbestand dat doen).
5. Ga naar tabblad **Importeren** en kies `sql/database.sql` → **Starten**.
6. Open de website: `http://localhost/praktijkneuro/index.php`

> Werkt het inloggen niet door een andere PHP-versie? Open dan eenmalig
> `http://localhost/praktijkneuro/maak_wachtwoord.php`, kopieer de SQL-regel
> en voer die uit in phpMyAdmin.

---

## Inloggen

Dashboard: `http://localhost/praktijkneuro/admin/login.php`

- **E-mail:** `b.burhani@praktijkburhani.nl`
- **Wachtwoord:** `Praktijk2025!`

---

## De webservice (API)

De webservice zit in `api/afspraken.php` en geeft antwoorden in JSON.

| Methode | URL | Wat het doet |
|---------|-----|--------------|
| GET | `api/afspraken.php?actie=spreekuren` | Lijst met spreekuren |
| POST | `api/afspraken.php?actie=aanvragen` | Nieuwe afspraak aanvragen |
| GET | `api/afspraken.php?actie=lijst` | Alle afspraken (alleen ingelogd) |
| POST | `api/afspraken.php?actie=status` | Status wijzigen (alleen ingelogd) |

---

## Mappenstructuur

```
praktijkneuro/
├── index.php              # homepage met afspraakformulier
├── config/
│   └── database.php       # databaseverbinding (PDO)
├── api/
│   └── afspraken.php      # DE WEBSERVICE (JSON-API)
├── includes/
│   └── functies.php       # herbruikbare hulpfuncties
├── admin/
│   ├── login.php          # inlogpagina
│   ├── dashboard.php      # overzicht van aanvragen
│   └── logout.php         # uitloggen
├── assets/
│   ├── css/stijl.css      # alle opmaak
│   └── js/
│       ├── app.js         # logica homepage
│       └── admin.js       # logica dashboard
├── ontwerp/
│   └── wireframes.png     # ontwerp van de schermen
├── sql/
│   └── database.sql       # database + testdata
└── run_tests.php          # automatische tests
```

---

## Testen

- **Automatisch:** open een terminal in de map en voer uit: `php run_tests.php`
  (21 tests).
- **Handmatig:** doorloop de website in de browser (aanvraag doen, inloggen,
  status wijzigen).

Alle tests slagen.

---

## Beveiliging

- Wachtwoorden worden versleuteld opgeslagen met `password_hash` (bcrypt).
- Alle databasevragen gebruiken **prepared statements** (PDO), zodat
  SQL-injectie niet mogelijk is.
- Het dashboard is afgeschermd: zonder login krijg je geen toegang tot de
  aanvragen.

> **Let op:** dit is een schoolproject dat lokaal draait. Voor een echte,
> openbare website horen wachtwoorden en databasegegevens nooit in een
> publieke repository te staan.
