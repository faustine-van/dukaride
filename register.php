<?php
require_once __DIR__ . '/helpers/bootstrap.php';

if (is_logged_in()) {
    redirect_to_dashboard();
}

$error = '';
$old = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    $error = validate_registration($_POST);
    if ($error === '') {
        register_user($_POST);
        set_flash('success', 'Account created! You can log in now.');
        redirect('login.php');
    }
}

$page_title = 'Register';
require_once __DIR__ . '/includes/header.php';
?>
<div class="form-card">
    <h1>Create your account</h1>
    <p class="form-sub">Choose Merchant if you own a shop, or Rider if you deliver.</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <label for="name">Full name (or shop name)</label>
        <input type="text" id="name" name="name" value="<?= old($old, 'name') ?>" required>

        <label for="phone">Phone number</label>
        <input type="text" id="phone" name="phone" value="<?= old($old, 'phone') ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= old($old, 'email') ?>" required>

        <label for="password">Password (min 6 characters)</label>
        <input type="password" id="password" name="password" required>

        <label for="role">I am a...</label>
        <select id="role" name="role" required>
            <option value="merchant" <?= ($old['role'] ?? '') === 'merchant' ? 'selected' : '' ?>>Merchant (shop owner)</option>
            <option value="rider" <?= ($old['role'] ?? '') === 'rider' ? 'selected' : '' ?>>Rider</option>
        </select>

        <button type="submit" class="btn btn-full">Create account</button>
    </form>
    <p class="form-link">Already registered? <a href="<?= BASE_URL ?>/login.php">Log in</a></p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
