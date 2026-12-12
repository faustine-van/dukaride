<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_role('rider');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('rider/dashboard.php');
}

$user = current_user();
$job_id = (int)($_POST['job_id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($action === 'claim') {
    $ok = claim_job($job_id, $user['id']);
    $message = $ok ? 'Job claimed. It is now in your list.' : 'Sorry, another rider already took this job.';
} elseif ($action === 'status') {
    $ok = update_job_status($job_id, $user['id']);
    $message = $ok ? 'Status updated.' : 'Could not update this job.';
} elseif ($action === 'cod') {
    $ok = mark_cod_collected($job_id, $user['id']);
    $message = $ok ? 'COD marked as collected.' : 'Could not update COD for this job.';
} else {
    $ok = false;
    $message = 'Unknown action.';
}

set_flash($ok ? 'success' : 'error', $message);
redirect('rider/dashboard.php');
