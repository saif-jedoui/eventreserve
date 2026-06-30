<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'models/User.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];
$name = $email = '';
$role = 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfCheck($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expirée, réessaie.';
    }

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = ($_POST['role'] ?? 'user') === 'organizer' ? 'organizer' : 'user';

    if ($name === '' || mb_strlen($name) < 2) {
        $errors[] = 'Le nom doit contenir au moins 2 caractères.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse e-mail invalide.';
    }
    if (mb_strlen($password) < 6) {
        $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }

    if (empty($errors) && findUserByEmail($pdo, $email)) {
        $errors[] = 'Un compte existe déjà avec cet e-mail.';
    }

    if (empty($errors)) {
        $userId = createUser($pdo, $name, $email, $password, $role);
        $user = findUserById($pdo, $userId);
        logUserIn($user);
        setFlash('success', 'Bienvenue, ' . $name . ' !');
        redirect('index.php');
    }
}

$pageTitle = 'Créer un compte — EventReserve';
require 'includes/header.php';
?>

<div class="container">
    <div class="form-card">
        <h2>Créer un compte</h2>
        <p class="subtitle">Rejoins EventReserve pour réserver ou organiser des événements.</p>

        <?php foreach ($errors as $error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="post" action="register.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="field">
                <label for="name">Nom complet</label>
                <input type="text" id="name" name="name" value="<?= e($name) ?>" required>
            </div>

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
            </div>

            <div class="field">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" minlength="6" required>
            </div>

            <div class="field">
                <label for="role">Je m'inscris en tant que</label>
                <select id="role" name="role">
                    <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>Visiteur (je réserve des places)</option>
                    <option value="organizer" <?= $role === 'organizer' ? 'selected' : '' ?>>Organisateur (je crée des événements)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-accent btn-block">Créer mon compte</button>
        </form>

        <p class="form-foot">Déjà inscrit ? <a href="login.php" style="color: var(--accent);">Se connecter</a></p>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
