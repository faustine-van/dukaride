<?php
$user = current_user();
$home = $user ? BASE_URL . '/' . $user['role'] . '/dashboard.php' : BASE_URL . '/login.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title ?? 'Welcome') ?> - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/header.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/footer.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/forms.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
    <?php if (!empty($extra_css)): ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/<?= e($extra_css) ?>">
    <?php endif; ?>
</head>
<body<?= !empty($auto_refresh) ? ' data-refresh="30"' : '' ?>>
<header class="site-header">
    <div class="header-inner" style="">
        <a class="logo" href="<?= BASE_URL ?>/">
            <span class="logo-icon"><i class="fa-solid fa-motorcycle"></i></span>
            <span class="logo-text"><?= APP_NAME ?></span>
        </a>
        <nav class="nav">
            <?php require __DIR__ . '/nav_links.php'; ?>
        </nav>
    </div>
</header>
<main class="<?= !empty($full_width) ? 'main-full' : 'container' ?>">