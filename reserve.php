<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'models/Event.php';
require_once 'models/Reservation.php';

header('Content-Type: application/json');

if (!isLoggedIn() || currentUserRole() !== 'user') {
    echo json_encode(['success' => false, 'message' => 'Tu dois être connecté en tant que visiteur pour réserver.']);
    exit;
}

if (!csrfCheck($_POST['csrf_token'] ?? null)) {
    echo json_encode(['success' => false, 'message' => 'Session expirée, recharge la page.']);
    exit;
}

$eventId = (int)($_POST['event_id'] ?? 0);
$seats   = max(1, (int)($_POST['seats'] ?? 1));

$event = getEventById($pdo, $eventId);
if (!$event) {
    echo json_encode(['success' => false, 'message' => "Cet événement n'existe pas."]);
    exit;
}

$result = createReservation($pdo, $eventId, currentUserId(), $seats);

if ($result['success']) {
    $updated = getEventById($pdo, $eventId);
    $result['seats_left'] = (int)$updated['seats_left'];
}

echo json_encode($result);
