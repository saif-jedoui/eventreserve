<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'models/User.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfCheck($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expirée, réessaie.';
    }

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($errors)) {
        $user = findUserByEmail($pdo, $email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'E-mail ou mot de passe incorrect.';
        } else {
            logUserIn($user);
            redirect('index.php');
        }
    }
}

$pageTitle = 'Connexion — EventReserve';
require 'includes/header.php';
?>

<div class="container">
    <div class="form-card">
        <h2>Connexion</h2>
        <p class="subtitle">Accède à ton compte EventReserve.</p>

        <?php foreach ($errors as $error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
            </div>

            <div class="field">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-accent btn-block">Se connecter</button>
        </form>

        <p class="form-foot">Pas encore de compte ? <a href="register.php" style="color: var(--accent);">S'inscrire</a></p>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
