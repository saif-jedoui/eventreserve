<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'models/Event.php';
require_once 'models/Reservation.php';

$eventId = (int)($_GET['id'] ?? 0);
$event = getEventById($pdo, $eventId);

if (!$event) {
    http_response_code(404);
    $pageTitle = 'Événement introuvable — EventReserve';
    require 'includes/header.php';
    echo '<div class="container"><div class="empty-state"><div class="glyph">🎟️</div><p>Cet événement n\'existe pas ou plus.</p></div></div>';
    require 'includes/footer.php';
    exit;
}

$myReservation = null;
if (isLoggedIn()) {
    $myReservation = findReservation($pdo, $eventId, currentUserId());
    if ($myReservation && $myReservation['status'] !== 'confirmed') {
        $myReservation = null;
    }
}

$seatsLeft = (int)$event['seats_left'];
$pageTitle = e($event['title']) . ' — EventReserve';
require 'includes/header.php';
?>

<div class="container event-detail">
    <span class="eyebrow">Événement</span>
    <h1><?= e($event['title']) ?></h1>

    <div class="event-meta">
        <div class="item">
            <span class="label">Date</span>
            <?= formatDate($event['event_date']) ?>
        </div>
        <div class="item">
            <span class="label">Lieu</span>
            📍 <?= e($event['location']) ?>
        </div>
        <div class="item">
            <span class="label">Organisateur</span>
            <?= e($event['organizer_name']) ?>
        </div>
        <div class="item">
            <span class="label">Places restantes</span>
            <span id="seats-left-value"><?= $seatsLeft ?></span> / <?= (int)$event['capacity'] ?>
        </div>
    </div>

    <p><?= nl2br(e($event['description'])) ?></p>

    <div id="reserve-message" class="alert" style="display:none;"></div>

    <div class="reserve-box">
        <?php if (!isLoggedIn()): ?>
            <p style="margin-bottom: 16px;">Connecte-toi pour réserver ta place.</p>
            <a href="login.php" class="btn btn-accent btn-block">Se connecter</a>

        <?php elseif (currentUserRole() === 'organizer'): ?>
            <p style="margin: 0;">Les organisateurs ne peuvent pas réserver de places.</p>

        <?php elseif ($myReservation): ?>
            <p style="margin-bottom: 16px; color: var(--success);">✓ Tu as déjà réservé <?= (int)$myReservation['seats'] ?> place(s).</p>
            <button
                class="btn btn-danger btn-block cancel-reservation"
                data-event-id="<?= (int)$eventId ?>"
                data-csrf="<?= e(csrfToken()) ?>"
            >Annuler ma réservation</button>

        <?php elseif ($seatsLeft <= 0): ?>
            <p style="margin: 0;">Cet événement est complet.</p>

        <?php else: ?>
            <form id="reserve-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="event_id" value="<?= (int)$eventId ?>">

                <div class="field">
                    <label for="seats">Nombre de places</label>
                    <input type="number" id="seats" name="seats" min="1" max="<?= $seatsLeft ?>" value="1" required>
                </div>

                <button type="submit" class="btn btn-accent btn-block">Réserver ma place</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
