<?php
/**
 * Modèle Event : toutes les requêtes liées aux événements.
 */

/** Liste tous les événements à venir, avec le nombre de places restantes */
function getUpcomingEvents(PDO $pdo, string $search = ''): array
{
    $sql = "
        SELECT e.*, u.name AS organizer_name,
               (e.capacity - COALESCE(SUM(CASE WHEN r.status = 'confirmed' THEN r.seats ELSE 0 END), 0)) AS seats_left
        FROM events e
        JOIN users u ON u.id = e.organizer_id
        LEFT JOIN reservations r ON r.event_id = e.id
        WHERE e.event_date >= NOW()
    ";
    $params = [];
    if ($search !== '') {
        $sql .= " AND (e.title LIKE ? OR e.location LIKE ?) ";
        $params[] = "%{$search}%";
        $params[] = "%{$search}%";
    }
    $sql .= " GROUP BY e.id ORDER BY e.event_date ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** Récupère un événement par son id, avec places restantes */
function getEventById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("
        SELECT e.*, u.name AS organizer_name,
               (e.capacity - COALESCE(SUM(CASE WHEN r.status = 'confirmed' THEN r.seats ELSE 0 END), 0)) AS seats_left
        FROM events e
        JOIN users u ON u.id = e.organizer_id
        LEFT JOIN reservations r ON r.event_id = e.id
        WHERE e.id = ?
        GROUP BY e.id
    ");
    $stmt->execute([$id]);
    $event = $stmt->fetch();
    return $event ?: null;
}

/** Liste les événements créés par un organisateur, avec total des réservations */
function getEventsByOrganizer(PDO $pdo, int $organizerId): array
{
    $stmt = $pdo->prepare("
        SELECT e.*,
               COALESCE(SUM(CASE WHEN r.status = 'confirmed' THEN r.seats ELSE 0 END), 0) AS seats_booked
        FROM events e
        LEFT JOIN reservations r ON r.event_id = e.id
        WHERE e.organizer_id = ?
        GROUP BY e.id
        ORDER BY e.event_date ASC
    ");
    $stmt->execute([$organizerId]);
    return $stmt->fetchAll();
}

function createEvent(PDO $pdo, int $organizerId, string $title, string $description, string $location, string $eventDate, int $capacity): int
{
    $stmt = $pdo->prepare(
        'INSERT INTO events (organizer_id, title, description, location, event_date, capacity) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$organizerId, $title, $description, $location, $eventDate, $capacity]);
    return (int)$pdo->lastInsertId();
}
