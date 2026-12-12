<?php
require_once __DIR__ . '/helpers/bootstrap.php';

if (is_logged_in()) {
    redirect_to_dashboard();
}

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (login_user($email, $_POST['password'] ?? '')) {
        redirect_to_dashboard();
    }
    $error = 'Wrong email or password.';
}

$page_title = 'Login';
require_once __DIR__ . '/includes/header.php';
?>
<div class="form-card">
    <h1>Welcome back</h1>
    <p class="form-sub">Log in to manage your deliveries.</p>
    <?php show_flash(); ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn btn-full">Log in</button>
    </form>
    <p class="form-link">No account yet? <a href="<?= BASE_URL ?>/register.php">Register</a></p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
