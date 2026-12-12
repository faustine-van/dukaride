<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_role('rider');

$user = current_user();
$summary = get_rider_summary($user['id']);
$my_jobs = get_rider_jobs($user['id']);
$open_jobs = get_open_jobs();
$cards = [
    ['Completed deliveries', $summary['done']],
    ['COD collected', money($summary['collected'])],
    ['COD not yet collected', money($summary['waiting'])],
];

$page_title = 'Rider Dashboard';
$auto_refresh = true;
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-top"><h1>Hello, <?= e($user['name']) ?></h1></div>
<?php show_flash(); ?>
<?php require __DIR__ . '/../includes/summary_cards.php'; ?>

<h2>Open jobs (any available rider)</h2>
<?php if (count($open_jobs) === 0): ?><p class="empty-note">No open jobs right now.</p><?php endif; ?>
<div class="job-grid">
    <?php foreach ($open_jobs as $job): $mode = 'open'; ?>
        <?php require __DIR__ . '/../includes/rider_job_card.php'; ?>
    <?php endforeach; ?>
</div>

<h2>My deliveries</h2>
<?php if (count($my_jobs) === 0): ?><p class="empty-note">You have no assigned deliveries yet.</p><?php endif; ?>
<div class="job-grid">
    <?php foreach ($my_jobs as $job): $mode = 'mine'; ?>
        <?php require __DIR__ . '/../includes/rider_job_card.php'; ?>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
