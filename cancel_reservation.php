<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'models/Reservation.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Tu dois être connecté.']);
    exit;
}

if (!csrfCheck($_POST['csrf_token'] ?? null)) {
    echo json_encode(['success' => false, 'message' => 'Session expirée, recharge la page.']);
    exit;
}

$eventId = (int)($_POST['event_id'] ?? 0);
$ok = cancelReservation($pdo, $eventId, currentUserId());

echo json_encode([
    'success' => $ok,
    'message' => $ok ? 'Réservation annulée.' : 'Impossible d\'annuler cette réservation.',
]);
