# 🎟️ EventReserve

Plateforme de réservation d'événements développée en **PHP natif**, **MySQL**, **HTML/CSS** et **JavaScript** (vanilla, sans framework).

Les visiteurs peuvent parcourir des événements et réserver leur place en temps réel (AJAX, sans rechargement de page). Les organisateurs peuvent créer des événements et suivre leurs réservations depuis un tableau de bord dédié.

## ✨ Fonctionnalités

- **Authentification sécurisée** : mots de passe hashés (`password_hash`), sessions PHP, protection CSRF sur tous les formulaires
- **Deux rôles** : visiteur (réserve des places) et organisateur (crée des événements)
- **Réservation en temps réel** : gestion de la capacité avec transactions SQL (`FOR UPDATE`) pour éviter la sur-réservation en cas d'accès concurrent
- **Recherche dynamique** : filtrage des événements côté client en JavaScript
- **Requêtes 100% préparées** (PDO) : protection contre les injections SQL
- **Design original** : identité visuelle "billet d'événement" (cartes perforées façon ticket déchirable)
- **Responsive** : utilisable sur mobile, tablette et desktop

## 🛠️ Stack technique

| Couche | Technologie |
|---|---|
| Frontend | HTML5, CSS3 (custom properties), JavaScript (Fetch API) |
| Backend | PHP 8 (procédural, organisé en mini-MVC) |
| Base de données | MySQL / MariaDB (PDO) |
| Sécurité | password_hash, requêtes préparées, jetons CSRF |

## 📁 Structure du projet

```
eventreserve/
├── config/
│   └── database.php       # Connexion PDO
├── includes/
│   ├── auth.php            # Sessions, CSRF, contrôle d'accès
│   ├── functions.php       # Helpers (échappement, dates, flash messages)
│   ├── header.php          # Partial commun
│   └── footer.php          # Partial commun
├── models/
│   ├── User.php
│   ├── Event.php
│   └── Reservation.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── sql/
│   └── schema.sql          # Schéma + données de démo
├── index.php                # Liste des événements
├── event.php                # Détail + réservation
├── login.php / register.php / logout.php
├── dashboard.php            # Vue organisateur ou visiteur
├── create_event.php         # Création d'événement (organisateur)
├── reserve.php               # Endpoint AJAX réservation
└── cancel_reservation.php    # Endpoint AJAX annulation
```

## 🚀 Installation locale (avec XAMPP / WAMP / MAMP)

1. Clone le dépôt dans le dossier `htdocs` (XAMPP) ou `www` (WAMP) :
   ```bash
   git clone https://github.com/TON_USERNAME/eventreserve.git
   ```
2. Démarre Apache et MySQL depuis ton panneau XAMPP/WAMP.
3. Crée la base de données en important `sql/schema.sql` via phpMyAdmin (ou en ligne de commande) :
   ```bash
   mysql -u root -p < sql/schema.sql
   ```
4. Vérifie les identifiants dans `config/database.php` (par défaut : `root` sans mot de passe, adapté à XAMPP/WAMP).
5. Ouvre `http://localhost/eventreserve` dans ton navigateur.

**Comptes de démonstration** (mot de passe : `password123`) :
- Organisateur : `organizer@demo.com`
- Visiteur : `user@demo.com`

## 🌍 Déploiement en ligne (hébergement gratuit)

1. Crée un compte sur [InfinityFree](https://infinityfree.net) ou [000webhost](https://www.000webhost.com/).
2. Crée une base de données MySQL depuis le panneau d'administration et note : hôte, nom de la base, utilisateur, mot de passe.
3. Mets à jour `config/database.php` avec ces identifiants.
4. Importe `sql/schema.sql` via phpMyAdmin fourni par l'hébergeur.
5. Upload tous les fichiers du projet via le gestionnaire de fichiers ou FTP (FileZilla) dans le dossier `htdocs` ou `public_html`.
6. Ton site est en ligne à l'adresse fournie par l'hébergeur (ex : `tonsite.infinityfreeapp.com`).

## 🔒 Sécurité mise en œuvre

- Requêtes SQL **100% préparées** via PDO (aucune concaténation de chaînes dans les requêtes)
- Mots de passe **hashés** avec `password_hash()` (jamais stockés en clair)
- Protection **CSRF** sur tous les formulaires sensibles
- **Échappement systématique** de toute sortie utilisateur (`htmlspecialchars`)
- Contrôle de **capacité avec verrouillage transactionnel** pour éviter les réservations en double sur les dernières places

## 📌 Pistes d'amélioration

- Upload d'image pour les événements
- Pagination de la liste d'événements
- Envoi d'un e-mail de confirmation de réservation
- Génération d'un billet PDF téléchargeable

## 👤 Auteur

Projet réalisé dans le cadre de l'apprentissage du développement web full-stack (HTML, CSS, JS, PHP, MySQL).
