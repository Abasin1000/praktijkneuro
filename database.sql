-- ============================================================
-- Database: Praktijk Burhani - Neurochirurgisch Patiëntenportaal
-- Auteur: Aba Burhani
-- Opdrachtgever: Dr. Bachtiar Burhani, neurochirurg
-- ============================================================
-- Dit script maakt de database aan en vult deze met testdata.
-- Uitvoeren via phpMyAdmin of: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS neuropraktijk
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE neuropraktijk;

-- ------------------------------------------------------------
-- Tabel: behandelaars (de artsen / het beheerdersaccount)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS afspraken;
DROP TABLE IF EXISTS spreekuren;
DROP TABLE IF EXISTS behandelaars;

CREATE TABLE behandelaars (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    naam            VARCHAR(100)  NOT NULL,
    email           VARCHAR(150)  NOT NULL UNIQUE,
    wachtwoord_hash VARCHAR(255)  NOT NULL,
    specialisme     VARCHAR(100)  NOT NULL DEFAULT 'Neurochirurgie',
    aangemaakt_op   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: spreekuren (welke soorten consulten zijn er)
-- ------------------------------------------------------------
CREATE TABLE spreekuren (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    naam        VARCHAR(100)  NOT NULL,
    omschrijving TEXT,
    duur_minuten INT          NOT NULL DEFAULT 30,
    actief      TINYINT(1)    NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel: afspraken (de aanvragen van patiënten)
-- ------------------------------------------------------------
CREATE TABLE afspraken (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    spreekuur_id    INT           NOT NULL,
    patient_naam    VARCHAR(120)  NOT NULL,
    patient_email   VARCHAR(150)  NOT NULL,
    patient_telefoon VARCHAR(30)  NOT NULL,
    geboortedatum   DATE          NOT NULL,
    gewenste_datum  DATE          NOT NULL,
    gewenst_dagdeel ENUM('ochtend','middag') NOT NULL,
    klacht          TEXT          NOT NULL,
    status          ENUM('nieuw','bevestigd','geweigerd','afgerond') NOT NULL DEFAULT 'nieuw',
    notitie_arts    TEXT,
    aangemaakt_op   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_afspraak_spreekuur
        FOREIGN KEY (spreekuur_id) REFERENCES spreekuren(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Testdata
-- ------------------------------------------------------------

-- Beheerdersaccount. Wachtwoord = "Praktijk2025!"
-- (hash hieronder is gemaakt met PHP password_hash, BCRYPT)
INSERT INTO behandelaars (naam, email, wachtwoord_hash, specialisme) VALUES
('Dr. Bachtiar Burhani', 'b.burhani@praktijkburhani.nl',
 '$2y$10$beNMMvhKWANWIY76eDJneOj.R4mxFnRaaecgJ8NaFhMF/E1otTqnG', 'Neurochirurgie');

INSERT INTO spreekuren (naam, omschrijving, duur_minuten) VALUES
('Eerste consult', 'Kennismaking en intake voor nieuwe patiënten met een verwijzing.', 45),
('Controle-afspraak', 'Vervolgafspraak na een eerdere behandeling of operatie.', 20),
('Tweede mening', 'Beoordeling van een diagnose of behandelplan van een andere arts.', 30),
('Nazorg operatie', 'Controle van het herstel na een neurochirurgische ingreep.', 30);

INSERT INTO afspraken (spreekuur_id, patient_naam, patient_email, patient_telefoon, geboortedatum, gewenste_datum, gewenst_dagdeel, klacht, status) VALUES
(1, 'Karim El Amrani', 'karim.elamrani@example.nl', '0612345678', '1985-03-12', '2026-06-22', 'ochtend', 'Aanhoudende rugpijn met uitstraling naar het linkerbeen na een val.', 'nieuw'),
(2, 'Sandra de Wit', 'sandra.dewit@example.nl', '0687654321', '1972-11-30', '2026-06-23', 'middag', 'Controle na hernia-operatie van vorig jaar.', 'bevestigd'),
(3, 'Youssef Bakker', 'youssef.bakker@example.nl', '0698765432', '1990-07-08', '2026-06-25', 'ochtend', 'Tweede mening gevraagd over een geadviseerde nekoperatie.', 'nieuw');
