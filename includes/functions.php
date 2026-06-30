<?php
/**
 * Fonctions utilitaires.
 */

/** Échappe une chaîne pour un affichage HTML sûr */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Formate une date MySQL en format lisible (ex: 15 sept. 2026, 09:00) */
function formatDate(string $mysqlDate): string
{
    $months = ['', 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
    $ts = strtotime($mysqlDate);
    $day   = date('d', $ts);
    $month = $months[(int)date('n', $ts)];
    $year  = date('Y', $ts);
    $time  = date('H:i', $ts);
    return "{$day} {$month} {$year}, {$time}";
}

/** Redirige vers une URL et arrête le script */
function redirect(string $url): void
{
    header("Location: {$url}");
    exit;
}

/** Stocke un message flash (succès ou erreur) à afficher après redirection */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Récupère et efface le message flash courant */
function getFlash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
