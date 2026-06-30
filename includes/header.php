<?php
/**
 * Partial réutilisé par toutes les pages.
 * Attend éventuellement une variable $pageTitle définie avant l'include.
 */
$pageTitle = $pageTitle ?? 'EventReserve';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container">
        <a href="index.php" class="brand">Event<span class="dot">Reserve</span></a>
        <nav class="nav-links">
            <a href="index.php">Événements</a>
            <?php if (isLoggedIn()): ?>
                <a href="dashboard.php">Tableau de bord</a>
                <?php if (currentUserRole() === 'organizer'): ?>
                    <a href="create_event.php">Créer un événement</a>
                <?php endif; ?>
                <span style="color: var(--text-muted); font-size: 0.85rem;">Bonjour, <?= e(currentUserName()) ?></span>
                <a href="logout.php" class="btn btn-ghost">Déconnexion</a>
            <?php else: ?>
                <a href="login.php">Connexion</a>
                <a href="register.php" class="btn btn-accent">S'inscrire</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php $flash = getFlash(); if ($flash): ?>
    <div class="container" style="padding-top: 24px;">
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    </div>
<?php endif; ?>
