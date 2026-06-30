<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'models/Event.php';
require_once 'models/Reservation.php';

requireLogin();

$pageTitle = 'Tableau de bord — EventReserve';
require 'includes/header.php';
?>

<div class="container" style="padding-bottom: 80px;">

<?php if (currentUserRole() === 'organizer'): ?>

    <div class="section-title">
        <h2>Mes événements</h2>
        <a href="create_event.php" class="btn btn-accent">+ Nouvel événement</a>
    </div>

    <?php $myEvents = getEventsByOrganizer($pdo, currentUserId()); ?>

    <?php if (empty($myEvents)): ?>
        <div class="empty-state">
            <div class="glyph">📋</div>
            <p>Tu n'as encore créé aucun événement.</p>
        </div>
    <?php else: ?>
        <?php foreach ($myEvents as $ev): ?>
            <div class="form-card wide" style="margin: 0 0 24px;">
                <h2 style="font-size:1.2rem;"><?= e($ev['title']) ?></h2>
                <p class="subtitle">
                    <?= formatDate($ev['event_date']) ?> · 📍 <?= e($ev['location']) ?>
                    · <span class="badge badge-accent"><?= (int)$ev['seats_booked'] ?> / <?= (int)$ev['capacity'] ?> places réservées</span>
                </p>

                <?php $reservations = getReservationsByEvent($pdo, $ev['id']); ?>
                <?php if (empty($reservations)): ?>
                    <p style="font-size:0.88rem;">Aucune réservation pour l'instant.</p>
                <?php else: ?>
                    <table class="dash-table">
                        <thead>
                        <tr><th>Participant</th><th>E-mail</th><th>Places</th><th>Réservé le</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($reservations as $r): ?>
                            <tr>
                                <td><?= e($r['user_name']) ?></td>
                                <td><?= e($r['email']) ?></td>
                                <td><?= (int)$r['seats'] ?></td>
                                <td><?= formatDate($r['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

<?php else: ?>

    <div class="section-title">
        <h2>Mes réservations</h2>
    </div>

    <?php $myReservations = getReservationsByUser($pdo, currentUserId()); ?>

    <?php if (empty($myReservations)): ?>
        <div class="empty-state">
            <div class="glyph">🎟️</div>
            <p>Tu n'as pas encore réservé de place. <a href="index.php" style="color: var(--accent);">Découvrir les événements</a></p>
        </div>
    <?php else: ?>
        <table class="dash-table">
            <thead>
            <tr><th>Événement</th><th>Date</th><th>Lieu</th><th>Places</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($myReservations as $r): ?>
                <tr>
                    <td><a href="event.php?id=<?= (int)$r['event_id'] ?>" style="color: var(--accent);"><?= e($r['title']) ?></a></td>
                    <td><?= formatDate($r['event_date']) ?></td>
                    <td><?= e($r['location']) ?></td>
                    <td><?= (int)$r['seats'] ?></td>
                    <td>
                        <button
                            class="btn btn-danger cancel-reservation"
                            data-event-id="<?= (int)$r['event_id'] ?>"
                            data-csrf="<?= e(csrfToken()) ?>"
                        >Annuler</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

<?php endif; ?>

</div>

<?php require 'includes/footer.php'; ?>
