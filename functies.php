<?php
/**
 * Algemene hulpfuncties
 * --------------------------------------------------
 * Kleine herbruikbare functies die op meerdere plekken gebruikt worden.
 */

/**
 * Maakt tekst veilig om in HTML te tonen (voorkomt XSS).
 */
function veilig(?string $tekst): string
{
    return htmlspecialchars($tekst ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Stuurt JSON terug naar de browser en stopt het script.
 * Wordt gebruikt door de webservice (API).
 */
function jsonAntwoord(array $data, int $statuscode = 200): void
{
    http_response_code($statuscode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Controleert of een e-mailadres geldig is.
 */
function geldigeEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Controleert of de ingelogde gebruiker een behandelaar is.
 * Zo niet, dan wordt hij naar de loginpagina gestuurd.
 */
function vereisLogin(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['behandelaar_id'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Zet een statuscode om naar een leesbaar label.
 */
function statusLabel(string $status): string
{
    $labels = [
        'nieuw'      => 'Nieuw',
        'bevestigd'  => 'Bevestigd',
        'geweigerd'  => 'Geweigerd',
        'afgerond'   => 'Afgerond',
    ];
    return $labels[$status] ?? $status;
}
