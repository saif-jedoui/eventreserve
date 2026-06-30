-- =========================================================
-- EventReserve - Schéma de base de données
-- =========================================================

CREATE DATABASE IF NOT EXISTS eventreserve CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eventreserve;

-- ---------------------------------------------------------
-- Table : users
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('organizer', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table : events
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    organizer_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    location VARCHAR(150) NOT NULL,
    event_date DATETIME NOT NULL,
    capacity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table : reservations
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    seats INT NOT NULL DEFAULT 1,
    status ENUM('confirmed', 'cancelled') NOT NULL DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_reservation (event_id, user_id),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Données de démonstration (optionnel)
-- ---------------------------------------------------------
-- Mot de passe pour les deux comptes de démo : "password123"
INSERT INTO users (name, email, password_hash, role) VALUES
('Sara Organisatrice', 'organizer@demo.com', '$2b$12$MuN2Hbq48gOjLZzti5CPmOf.q2a03x6dnb.G1CM7Id5CTuZk0hZD2', 'organizer'),
('Karim Visiteur', 'user@demo.com', '$2b$12$MuN2Hbq48gOjLZzti5CPmOf.q2a03x6dnb.G1CM7Id5CTuZk0hZD2', 'user');

INSERT INTO events (organizer_id, title, description, location, event_date, capacity) VALUES
(1, 'Conférence Web Tunis', 'Une journée dédiée aux dernières tendances du développement web.', 'Tunis, Palais des Congrès', '2026-09-15 09:00:00', 80),
(1, 'Atelier UI/UX Design', 'Apprenez à concevoir des interfaces qui marquent les esprits.', 'Sousse, Espace Créatif', '2026-08-02 14:00:00', 25);
