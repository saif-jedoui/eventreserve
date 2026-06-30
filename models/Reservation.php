<?php
/**
 * Modèle Reservation : toutes les requêtes liées aux réservations.
 */

/** Vérifie si un utilisateur a déjà une réservation confirmée pour un événement */
function findReservation(PDO $pdo, int $eventId, int $userId): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE event_id = ? AND user_id = ? LIMIT 1');
    $stmt->execute([$eventId, $userId]);
    $res = $stmt->fetch();
    return $res ?: null;
}

/**
 * Crée une réservation de façon sûre (transaction + verrouillage) pour éviter
 * la sur-réservation en cas d'accès concurrent.
 */
function createReservation(PDO $pdo, int $eventId, int $userId, int $seats): array
{
    $pdo->beginTransaction();
    try {
        // Verrouille la ligne de l'événement le temps de la transaction
        $stmt = $pdo->prepare('SELECT capacity FROM events WHERE id = ? FOR UPDATE');
        $stmt->execute([$eventId]);
        $event = $stmt->fetch();

        if (!$event) {
            $pdo->rollBack();
            return ['success' => false, 'message' => "Cet événement n'existe pas."];
        }

        $stmt = $pdo->prepare("
            SELECT COALESCE(SUM(seats), 0) AS total
            FROM reservations
            WHERE event_id = ? AND status = 'confirmed'
        ");
        $stmt->execute([$eventId]);
        $booked = (int)$stmt->fetch()['total'];

        $seatsLeft = (int)$event['capacity'] - $booked;
        if ($seats > $seatsLeft) {
            $pdo->rollBack();
            return ['success' => false, 'message' => "Il ne reste que {$seatsLeft} place(s) disponible(s)."];
        }

        // Si une réservation annulée existe déjà, on la réactive plutôt que d'en créer une nouvelle
        $existing = findReservation($pdo, $eventId, $userId);
        if ($existing) {
            $stmt = $pdo->prepare("UPDATE reservations SET seats = ?, status = 'confirmed' WHERE id = ?");
            $stmt->execute([$seats, $existing['id']]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO reservations (event_id, user_id, seats, status) VALUES (?, ?, ?, "confirmed")');
            $stmt->execute([$eventId, $userId, $seats]);
        }

        $pdo->commit();
        return ['success' => true, 'message' => 'Réservation confirmée !'];
    } catch (Exception $e) {
        $pdo->rollBack();
        return ['success' => false, 'message' => 'Une erreur est survenue, réessaie.'];
    }
}

function cancelReservation(PDO $pdo, int $eventId, int $userId): bool
{
    $stmt = $pdo->prepare("UPDATE reservations SET status = 'cancelled' WHERE event_id = ? AND user_id = ?");
    return $stmt->execute([$eventId, $userId]);
}

/** Liste les réservations d'un utilisateur, avec infos de l'événement */
function getReservationsByUser(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare("
        SELECT r.*, e.title, e.event_date, e.location
        FROM reservations r
        JOIN events e ON e.id = r.event_id
        WHERE r.user_id = ? AND r.status = 'confirmed'
        ORDER BY e.event_date ASC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/** Liste les réservations pour un événement donné (vue organisateur) */
function getReservationsByEvent(PDO $pdo, int $eventId): array
{
    $stmt = $pdo->prepare("
        SELECT r.*, u.name AS user_name, u.email
        FROM reservations r
        JOIN users u ON u.id = r.user_id
        WHERE r.event_id = ? AND r.status = 'confirmed'
        ORDER BY r.created_at ASC
    ");
    $stmt->execute([$eventId]);
    return $stmt->fetchAll();
}
