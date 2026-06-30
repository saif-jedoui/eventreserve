<?php
/**
 * Connexion à la base de données via PDO.
 * Modifie ces valeurs selon ton hébergeur (InfinityFree, 000webhost, etc.)
 */

// --- Identifiants de connexion ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'eventreserve');
define('DB_USER', 'root');      // à remplacer par l'utilisateur fourni par ton hébergeur
define('DB_PASS', '');          // à remplacer par le mot de passe fourni par ton hébergeur

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // En production, on ne montre jamais l'erreur brute à l'utilisateur
    die('Erreur de connexion à la base de données. Réessaie plus tard.');
}
