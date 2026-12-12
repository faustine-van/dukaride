<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_role('merchant');

$user = current_user();
$summary = get_merchant_summary($user['id']);
$jobs = get_merchant_jobs($user['id']);
$cards = [
    ['Deliveries today', $summary['total']],
    ['COD collected today', money($summary['cod_total'])],
    ['Pending deliveries today', $summary['pending']],
];

$page_title = 'Merchant Dashboard';
$auto_refresh = true;
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-top">
    <h1>Hello, <?= e($user['name']) ?></h1>
    <a class="btn" href="<?= BASE_URL ?>/merchant/create_job.php">+ New delivery</a>
</div>
<?php show_flash(); ?>
<?php require __DIR__ . '/../includes/summary_cards.php'; ?>

<h2>Your deliveries</h2>
<?php require __DIR__ . '/../includes/merchant_jobs_table.php'; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
