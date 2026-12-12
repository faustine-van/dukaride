<?php if ($user): ?>
    <a class="nav-link" href="<?= $home ?>">Dashboard</a>
    <?php if ($user['role'] === 'merchant'): ?>
        <a class="nav-link" href="<?= BASE_URL ?>/merchant/create_job.php">New delivery</a>
    <?php endif; ?>
    <span class="nav-user"><?= e($user['name']) ?> (<?= e($user['role']) ?>)</span>
    <a class="nav-btn nav-btn-light" href="<?= BASE_URL ?>/logout.php">Logout</a>
<?php else: ?>
    <a class="nav-link nav-hide-small" href="<?= BASE_URL ?>/login.php">Sign in</a>
    <a class="nav-btn" href="<?= BASE_URL ?>/register.php">Get started</a>
<?php endif; ?>