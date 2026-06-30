<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'models/Event.php';

$search = trim($_GET['q'] ?? '');
$events = getUpcomingEvents($pdo, $search);

$pageTitle = 'EventReserve — Trouve ton prochain événement';
require 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <span class="eyebrow">Réservation d'événements</span>
        <h1>Un billet, une place garantie.</h1>
        <p class="lead">Découvre des événements près de chez toi et réserve ta place en quelques secondes — sans file d'attente, sans surprise.</p>

        <form class="search-bar" method="get" action="index.php">
            <input
                type="text"
                id="event-search"
                name="q"
                placeholder="Rechercher un événement ou une ville..."
                value="<?= e($search) ?>"
                autocomplete="off"
            >
        </form>
    </div>
</section>

<div class="container">
    <div class="section-title">
        <h2>Événements à venir</h2>
        <span class="count"><span id="events-count"><?= count($events) ?></span> résultat<?= count($events) > 1 ? 's' : '' ?></span>
    </div>

    <?php if (empty($events)): ?>
        <div class="empty-state">
            <div class="glyph">🎟️</div>
            <p>Aucun événement à venir pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="events-grid">
            <?php foreach ($events as $event): ?>
                <?php
                    $searchKey = mb_strtolower($event['title'] . ' ' . $event['location']);
                    $seatsLeft = (int)$event['seats_left'];
                    $seatsClass = $seatsLeft <= 0 ? 'full' : ($seatsLeft <= 5 ? 'low' : '');
                ?>
                <a href="event.php?id=<?= (int)$event['id'] ?>" class="ticket" data-search="<?= e($searchKey) ?>">
                    <div class="ticket-body">
                        <div class="ticket-date"><?= formatDate($event['event_date']) ?></div>
                        <h3><?= e($event['title']) ?></h3>
                        <p class="ticket-location">📍 <?= e($event['location']) ?></p>
                    </div>
                    <div class="ticket-perforation"></div>
                    <div class="ticket-stub">
                        <span>Par <?= e($event['organizer_name']) ?></span>
                        <span class="seats-left <?= $seatsClass ?>">
                            <?= $seatsLeft > 0 ? "{$seatsLeft} places restantes" : 'Complet' ?>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <div id="no-results" class="empty-state" style="display:none;">
            <div class="glyph">🔍</div>
            <p>Aucun événement ne correspond à ta recherche.</p>
        </div>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
