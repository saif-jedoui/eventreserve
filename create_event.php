<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'models/Event.php';

requireRole('organizer');

$errors = [];
$title = $description = $location = $eventDate = '';
$capacity = 20;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfCheck($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expirée, réessaie.';
    }

    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $eventDate   = trim($_POST['event_date'] ?? '');
    $capacity    = (int)($_POST['capacity'] ?? 0);

    if (mb_strlen($title) < 3) {
        $errors[] = 'Le titre doit contenir au moins 3 caractères.';
    }
    if ($location === '') {
        $errors[] = 'Le lieu est obligatoire.';
    }
    if ($eventDate === '' || strtotime($eventDate) === false || strtotime($eventDate) < time()) {
        $errors[] = "La date doit être valide et dans le futur.";
    }
    if ($capacity < 1) {
        $errors[] = 'La capacité doit être d\'au moins 1 place.';
    }

    if (empty($errors)) {
        $eventId = createEvent(
            $pdo,
            currentUserId(),
            $title,
            $description,
            $location,
            date('Y-m-d H:i:s', strtotime($eventDate)),
            $capacity
        );
        setFlash('success', 'Événement créé avec succès !');
        redirect('event.php?id=' . $eventId);
    }
}

$pageTitle = 'Créer un événement — EventReserve';
require 'includes/header.php';
?>

<div class="container">
    <div class="form-card wide">
        <h2>Créer un événement</h2>
        <p class="subtitle">Renseigne les détails, ton événement sera visible immédiatement.</p>

        <?php foreach ($errors as $error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="post" action="create_event.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="field">
                <label for="title">Titre de l'événement</label>
                <input type="text" id="title" name="title" value="<?= e($title) ?>" required>
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?= e($description) ?></textarea>
            </div>

            <div class="field">
                <label for="location">Lieu</label>
                <input type="text" id="location" name="location" value="<?= e($location) ?>" required>
            </div>

            <div class="field">
                <label for="event_date">Date et heure</label>
                <input type="datetime-local" id="event_date" name="event_date" value="<?= e($eventDate) ?>" required>
            </div>

            <div class="field">
                <label for="capacity">Capacité (nombre de places)</label>
                <input type="number" id="capacity" name="capacity" min="1" value="<?= (int)$capacity ?>" required>
            </div>

            <button type="submit" class="btn btn-accent btn-block">Publier l'événement</button>
        </form>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
