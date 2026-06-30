<?php
/**
 * Gestion de l'authentification et des sessions.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Retourne true si un utilisateur est connecté */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/** Retourne l'id de l'utilisateur connecté, ou null */
function currentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/** Retourne le rôle de l'utilisateur connecté, ou null */
function currentUserRole(): ?string
{
    return $_SESSION['user_role'] ?? null;
}

/** Retourne le nom de l'utilisateur connecté, ou null */
function currentUserName(): ?string
{
    return $_SESSION['user_name'] ?? null;
}

/** Bloque l'accès à la page si l'utilisateur n'est pas connecté */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

/** Bloque l'accès à la page si l'utilisateur n'a pas le rôle attendu */
function requireRole(string $role): void
{
    requireLogin();
    if (currentUserRole() !== $role) {
        header('Location: index.php');
        exit;
    }
}

/** Connecte un utilisateur en créant sa session */
function logUserIn(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];
}

/** Déconnecte l'utilisateur courant */
function logUserOut(): void
{
    $_SESSION = [];
    session_destroy();
}

/** Génère (ou réutilise) un jeton CSRF pour les formulaires */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Vérifie le jeton CSRF envoyé par un formulaire */
function csrfCheck(?string $token): bool
{
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
